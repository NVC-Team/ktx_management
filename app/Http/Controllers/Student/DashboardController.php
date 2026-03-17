<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Find current active contract
        $currentContract = Contract::with('bed.room.building')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        // Find unpaid invoices
        $unpaidInvoices = Invoice::where('user_id', $user->id)
            ->where('status', 'unpaid')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('student.dashboard.index', compact('currentContract', 'unpaidInvoices'));
    }
}
