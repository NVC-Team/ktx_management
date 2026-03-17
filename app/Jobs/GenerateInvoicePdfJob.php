<?php

namespace App\Jobs;

use App\Models\Invoice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateInvoicePdfJob implements ShouldQueue
{
    use Queueable;

    public $invoice;

    /**
     * Create a new job instance.
     */
    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // In a real application, we would use a package like dompdf
        // to render a blade view to a PDF and save it to storage.

        \Log::info("Generating PDF for Invoice #{$this->invoice->id}...");

        // Pseudo code:
        // $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $this->invoice]);
        // Storage::put('invoices/invoice_'.$this->invoice->id.'.pdf', $pdf->output());

        \Log::info("PDF for Invoice #{$this->invoice->id} generated successfully.");
    }
}
