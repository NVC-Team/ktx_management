<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Building;
use App\Models\Invoice;
use App\Models\Bed;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'student')->count();
        $totalBuildings = Building::count();
        $unpaidInvoicesCount = Invoice::where('status', 'unpaid')->count();

        $recentUsers = User::latest()->take(5)->get();

        $totalBeds = Bed::count() ?: 1;
        $occupiedBeds = Bed::where('status', 'occupied')->count();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalBuildings',
            'unpaidInvoicesCount',
            'recentUsers',
            'totalBeds',
            'occupiedBeds'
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
