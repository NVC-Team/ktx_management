<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\Room;
use App\Models\Building;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = date('Y-m');
        $lastMonth = Carbon::now()->subMonth()->format('Y-m');

        // --- Core Stats ---
        $totalBeds = Bed::count() ?: 0;
        $occupiedBeds = Bed::where('status', 'occupied')->count();
        $availableBeds = $totalBeds - $occupiedBeds;
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;

        $totalRooms = Room::count();
        $totalBuildings = Building::count();
        $activeContracts = Contract::where('status', 'active')->count();
        $pendingContracts = Contract::where('status', 'pending')->count();
        $pendingMaintenance = MaintenanceRequest::where('status', 'pending')->count();
        $totalStudents = Contract::where('status', 'active')->distinct('user_id')->count('user_id');

        // --- Invoice Stats ---
        $currentMonthInvoices = Invoice::where('billing_month', $currentMonth)->count();
        $currentMonthPaid = Invoice::where('billing_month', $currentMonth)->where('status', 'paid')->count();
        $currentMonthUnpaid = Invoice::where('billing_month', $currentMonth)->where('status', 'unpaid')->count();
        $paymentRate = $currentMonthInvoices > 0 ? round(($currentMonthPaid / $currentMonthInvoices) * 100) : 0;

        // Revenue
        $currentMonthRevenue = Invoice::where('billing_month', $currentMonth)->where('status', 'paid')->sum('total_amount');
        $lastMonthRevenue = Invoice::where('billing_month', $lastMonth)->where('status', 'paid')->sum('total_amount');
        $totalUnpaidAmount = Invoice::where('status', 'unpaid')->sum('total_amount');
        $revenueChange = $lastMonthRevenue > 0 ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100) : 0;

        // --- Building Stats for chart ---
        $buildingStats = Building::withCount(['rooms'])
            ->get()
            ->map(function ($b) {
                $roomIds = Room::where('building_id', $b->id)->pluck('id');
                $totalBeds = Bed::whereIn('room_id', $roomIds)->count();
                $occupiedBeds = Bed::whereIn('room_id', $roomIds)->where('status', 'occupied')->count();
                $b->total_beds = $totalBeds;
                $b->occupied_beds = $occupiedBeds;
                $b->rate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;
                return $b;
            });

        // --- Recent maintenance ---
        $recentMaintenance = MaintenanceRequest::with(['room.building', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // --- Recent invoices ---
        $recentInvoices = Invoice::with(['user', 'contract.bed.room'])
            ->latest()
            ->take(5)
            ->get();

        // --- Contracts expiring soon (in 30 days) ---
        $expiringContracts = Contract::with(['user', 'bed.room'])
            ->where('status', 'active')
            ->where('end_date', '<=', Carbon::now()->addDays(30))
            ->where('end_date', '>=', Carbon::now())
            ->orderBy('end_date')
            ->take(5)
            ->get();

        return view('manager.dashboard.index', compact(
            'totalBeds', 'occupiedBeds', 'availableBeds', 'occupancyRate',
            'totalRooms', 'totalBuildings', 'activeContracts', 'pendingContracts',
            'pendingMaintenance', 'totalStudents',
            'currentMonthInvoices', 'currentMonthPaid', 'currentMonthUnpaid', 'paymentRate',
            'currentMonthRevenue', 'lastMonthRevenue', 'totalUnpaidAmount', 'revenueChange',
            'buildingStats', 'recentMaintenance', 'recentInvoices', 'expiringContracts',
            'currentMonth'
        ));
    }
}
