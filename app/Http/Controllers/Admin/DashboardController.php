<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Building;
use App\Models\Room;
use App\Models\Invoice;
use App\Models\Bed;
use App\Models\Contract;
use App\Models\MaintenanceRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = date('Y-m');
        $lastMonth = Carbon::now()->subMonth()->format('Y-m');

        // --- User Stats ---
        $totalStudents = User::where('role', 'student')->count();
        $totalManagers = User::where('role', 'manager')->count();
        $totalUsers = User::count();
        $newStudentsThisMonth = User::where('role', 'student')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // --- Infrastructure ---
        $totalBuildings = Building::count();
        $totalRooms = Room::count();
        $totalBeds = Bed::count() ?: 1;
        $occupiedBeds = Bed::where('status', 'occupied')->count();
        $availableBeds = $totalBeds - $occupiedBeds;
        $occupancyRate = round(($occupiedBeds / $totalBeds) * 100);

        // --- Contract Stats ---
        $activeContracts = Contract::where('status', 'active')->count();
        $pendingContracts = Contract::where('status', 'pending')->count();
        $expiringContracts = Contract::where('status', 'active')
            ->where('end_date', '<=', Carbon::now()->addDays(30))
            ->where('end_date', '>=', Carbon::now())
            ->count();

        // --- Financial Stats ---
        $currentMonthRevenue = Invoice::where('billing_month', $currentMonth)->where('status', 'paid')->sum('total_amount');
        $lastMonthRevenue = Invoice::where('billing_month', $lastMonth)->where('status', 'paid')->sum('total_amount');
        $totalRevenue = Invoice::where('status', 'paid')->sum('total_amount');
        $totalUnpaid = Invoice::where('status', 'unpaid')->sum('total_amount');
        $unpaidCount = Invoice::where('status', 'unpaid')->count();
        $revenueChange = $lastMonthRevenue > 0 ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100) : 0;

        $currentMonthInvoices = Invoice::where('billing_month', $currentMonth)->count();
        $currentMonthPaid = Invoice::where('billing_month', $currentMonth)->where('status', 'paid')->count();
        $paymentRate = $currentMonthInvoices > 0 ? round(($currentMonthPaid / $currentMonthInvoices) * 100) : 0;

        // --- Monthly Revenue (last 6 months) ---
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $key = $month->format('Y-m');
            $label = $month->format('m/Y');
            $rev = Invoice::where('billing_month', $key)->where('status', 'paid')->sum('total_amount');
            $monthlyRevenue[] = ['label' => $label, 'amount' => $rev];
        }
        $maxRevenue = max(array_column($monthlyRevenue, 'amount')) ?: 1;

        // --- Building Stats ---
        $buildingStats = Building::withCount(['rooms'])->get()->map(function ($b) {
            $roomIds = Room::where('building_id', $b->id)->pluck('id');
            $b->total_beds = Bed::whereIn('room_id', $roomIds)->count();
            $b->occupied_beds = Bed::whereIn('room_id', $roomIds)->where('status', 'occupied')->count();
            $b->rate = $b->total_beds > 0 ? round(($b->occupied_beds / $b->total_beds) * 100) : 0;
            return $b;
        });

        // --- Recent Users ---
        $recentUsers = User::latest()->take(5)->get();

        // --- Pending Maintenance ---
        $pendingMaintenance = MaintenanceRequest::where('status', 'pending')->count();

        return view('admin.dashboard.index', compact(
            'totalStudents', 'totalManagers', 'totalUsers', 'newStudentsThisMonth',
            'totalBuildings', 'totalRooms', 'totalBeds', 'occupiedBeds', 'availableBeds', 'occupancyRate',
            'activeContracts', 'pendingContracts', 'expiringContracts',
            'currentMonthRevenue', 'lastMonthRevenue', 'totalRevenue', 'totalUnpaid', 'unpaidCount',
            'revenueChange', 'paymentRate', 'currentMonthInvoices', 'currentMonthPaid',
            'monthlyRevenue', 'maxRevenue', 'buildingStats', 'recentUsers', 'pendingMaintenance',
            'currentMonth'
        ));
    }

    public function export()
    {
        $filename = "system_report_" . date('Y-m-d_H-i-s') . ".csv";

        $users = User::count();
        $buildings = Building::count();
        $invoices = Invoice::where('status', 'unpaid')->count();
        $occupied = Bed::where('status', 'occupied')->count();
        $totalBeds = Bed::count();

        $output = "Hieu Suat He Thong KTX\n";
        $output .= "Ngay Export," . date('Y-m-d H:i:s') . "\n\n";
        $output .= "Chi Tieu,Gia Tri\n";
        $output .= "Tong Nguoi Dung," . $users . "\n";
        $output .= "Tong Toa Nha," . $buildings . "\n";
        $output .= "Phong Da Thue," . $occupied . "/" . $totalBeds . "\n";
        $output .= "Hoa Don Chua Thanh Toan," . $invoices . "\n";

        return response($output, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
