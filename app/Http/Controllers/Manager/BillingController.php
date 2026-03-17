<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    protected $billingService;

    public function __construct(\App\Services\BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index(Request $request)
    {
        $filterMonth = $request->get('month');

        $query = \App\Models\Invoice::with(['user', 'contract.bed.room'])
            ->orderBy('created_at', 'desc');

        if ($filterMonth) {
            $query->where('billing_month', $filterMonth);
        }

        $recentInvoices = $query->paginate(15)->appends($request->query());

        // Get list of available months for filter dropdown
        $availableMonths = \App\Models\Invoice::selectRaw('DISTINCT billing_month')
            ->orderBy('billing_month', 'desc')
            ->pluck('billing_month');

        return view('manager.billing.index', compact('recentInvoices', 'availableMonths', 'filterMonth'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'billing_month' => 'required|date_format:Y-m',
        ]);

        // Prevent generating invoices for future months
        if ($request->billing_month > date('Y-m')) {
            return redirect()->back()->with('error', 'Không thể tạo hóa đơn cho tháng trong tương lai.');
        }

        try {
            $count = $this->billingService->generateInvoicesForMonth($request->billing_month);

            if ($count > 0) {
                return redirect()->back()->with('success', "Đã phát hành thành công {$count} hóa đơn cho kỳ {$request->billing_month}.");
            } else {
                return redirect()->back()->with('success', "Không có hóa đơn mới nào cần phát hành cho kỳ {$request->billing_month} (hoặc chưa có dữ liệu điện nước).");
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi khi tạo hóa đơn: ' . $e->getMessage());
        }
    }
}
