<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
class InvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $invoices = Invoice::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        // Auth check happens in middleware, but just to be safe it belongs to user
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        return view('student.invoices.show', compact('invoice'));
    }
}
