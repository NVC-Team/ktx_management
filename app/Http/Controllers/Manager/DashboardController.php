<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\Contract;
use App\Models\MaintenanceRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBeds = Bed::count() ?: 0;
        $availableBeds = Bed::where('status', 'available')->count();
        $activeContracts = Contract::where('status', 'active')->count();
        $pendingMaintenance = MaintenanceRequest::where('status', 'pending')->count();

        $requests = MaintenanceRequest::with(['room.building', 'user'])
            ->latest()
            ->take(4)
            ->get();

        return view('manager.dashboard.index', compact(
            'totalBeds',
            'availableBeds',
            'activeContracts',
            'pendingMaintenance',
            'requests'
        ));
    }
}
