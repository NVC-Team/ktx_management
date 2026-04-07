<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\MonthlyUsage;
use App\Models\Invoice;
use App\Services\BillingService;
use Carbon\Carbon;

class BillingController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', date('Y-m'));
        $filterMonth = $request->get('invoice_month');

        // Get all rooms that have active contracts (rooms with students)
        $billingEnd = Carbon::parse($selectedMonth . '-01')->endOfMonth();

        $rooms = Room::with(['building', 'roomType', 'beds.contracts' => function ($q) use ($billingEnd) {
            $q->where('status', 'active')
              ->where('start_date', '<=', $billingEnd);
        }])
        ->whereHas('beds.contracts', function ($q) use ($billingEnd) {
            $q->where('status', 'active')
              ->where('start_date', '<=', $billingEnd);
        })
        ->orderBy('name')
        ->get();

        // Load existing usage data for the selected month
        $usages = MonthlyUsage::where('billing_month', $selectedMonth)
            ->get()
            ->keyBy('room_id');

        // Count how many rooms already have usage data
        $roomsWithUsage = $usages->count();
        $totalRooms = $rooms->count();

        // Check if invoices already exist for this month
        $invoicesExist = Invoice::where('billing_month', $selectedMonth)->exists();

        // Get utility rates for display
        $electricRate = \App\Models\UtilityRate::where('type', 'electric')
            ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();
        $waterRate = \App\Models\UtilityRate::where('type', 'water')
            ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();

        // Invoice list
        $invoiceQuery = Invoice::with(['user', 'contract.bed.room'])
            ->orderBy('created_at', 'desc');

        if ($filterMonth) {
            $invoiceQuery->where('billing_month', $filterMonth);
        }

        $recentInvoices = $invoiceQuery->paginate(15)->appends($request->query());

        $availableMonths = Invoice::selectRaw('DISTINCT billing_month')
            ->orderBy('billing_month', 'desc')
            ->pluck('billing_month');

        return view('manager.billing.index', compact(
            'rooms', 'usages', 'selectedMonth', 'roomsWithUsage', 'totalRooms',
            'invoicesExist', 'electricRate', 'waterRate',
            'recentInvoices', 'availableMonths', 'filterMonth'
        ));
    }

    /**
     * Save monthly electric/water meter readings for rooms.
     */
    public function saveUsage(Request $request)
    {
        $request->validate([
            'billing_month' => 'required|date_format:Y-m',
            'usages' => 'required|array',
            'usages.*.room_id' => 'required|exists:rooms,id',
            'usages.*.electric_old' => 'required|numeric|min:0',
            'usages.*.electric_new' => 'required|numeric|min:0',
            'usages.*.water_old' => 'required|numeric|min:0',
            'usages.*.water_new' => 'required|numeric|min:0',
        ]);

        $billingMonth = $request->billing_month;
        $saved = 0;

        foreach ($request->usages as $data) {
            // Validate: new must be >= old
            if ($data['electric_new'] < $data['electric_old']) {
                return redirect()->back()->with('error', "Chỉ số điện mới phải lớn hơn hoặc bằng chỉ số cũ (Phòng ID: {$data['room_id']}).");
            }
            if ($data['water_new'] < $data['water_old']) {
                return redirect()->back()->with('error', "Chỉ số nước mới phải lớn hơn hoặc bằng chỉ số cũ (Phòng ID: {$data['room_id']}).");
            }

            MonthlyUsage::updateOrCreate(
                [
                    'room_id' => $data['room_id'],
                    'billing_month' => $billingMonth,
                ],
                [
                    'electric_old' => $data['electric_old'],
                    'electric_new' => $data['electric_new'],
                    'water_old' => $data['water_old'],
                    'water_new' => $data['water_new'],
                ]
            );
            $saved++;
        }

        return redirect()
            ->route('manager.billing.index', ['month' => $billingMonth])
            ->with('success', "Đã lưu chỉ số điện/nước cho {$saved} phòng trong kỳ {$billingMonth}.");
    }

    public function generate(Request $request)
    {
        $request->validate([
            'billing_month' => 'required|date_format:Y-m',
        ]);

        if ($request->billing_month > date('Y-m')) {
            return redirect()->back()->with('error', 'Không thể tạo hóa đơn cho tháng trong tương lai.');
        }

        // Check if usage data exists for this month
        $usageCount = MonthlyUsage::where('billing_month', $request->billing_month)->count();
        if ($usageCount === 0) {
            return redirect()->back()->with('error', 'Chưa có dữ liệu chỉ số điện/nước cho tháng này. Vui lòng nhập chỉ số trước khi tạo hóa đơn.');
        }

        try {
            $count = $this->billingService->generateInvoicesForMonth($request->billing_month);

            if ($count > 0) {
                return redirect()
                    ->route('manager.billing.index', ['month' => $request->billing_month])
                    ->with('success', "Đã phát hành thành công {$count} hóa đơn cho kỳ {$request->billing_month}.");
            } else {
                return redirect()->back()->with('success', "Không có hóa đơn mới nào cần phát hành cho kỳ {$request->billing_month}.");
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi khi tạo hóa đơn: ' . $e->getMessage());
        }
    }

    /**
     * Delete a single invoice.
     */
    public function destroyInvoice(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->back()->with('error', 'Không thể xóa hóa đơn đã thanh toán.');
        }

        $month = $invoice->billing_month;
        $invoice->delete();

        return redirect()
            ->route('manager.billing.index', ['month' => $month])
            ->with('success', 'Đã xóa hóa đơn thành công.');
    }

    /**
     * Delete all invoices for a billing month.
     */
    public function destroyMonthInvoices(Request $request)
    {
        $request->validate([
            'billing_month' => 'required|date_format:Y-m',
        ]);

        $month = $request->billing_month;

        $paidCount = Invoice::where('billing_month', $month)->where('status', 'paid')->count();
        if ($paidCount > 0) {
            return redirect()->back()->with('error', "Không thể xóa tất cả — có {$paidCount} hóa đơn đã thanh toán trong tháng này.");
        }

        $deleted = Invoice::where('billing_month', $month)->delete();

        return redirect()
            ->route('manager.billing.index', ['month' => $month])
            ->with('success', "Đã xóa {$deleted} hóa đơn của tháng {$month}.");
    }
}
