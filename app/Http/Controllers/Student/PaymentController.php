<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(\App\Services\PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function init(\App\Models\Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id() || $invoice->status === 'paid') {
            abort(403, 'Hóa đơn không hợp lệ hoặc đã thanh toán.');
        }

        try {
            $paymentUrl = $this->paymentService->createPaymentUrl($invoice->id, $invoice->total_amount);
            return redirect()->to($paymentUrl);
        } catch (\Throwable $e) {
            return redirect()->route('student.invoices.show', $invoice->id)
                ->with('error', 'Không thể kết nối cổng thanh toán PayOS. Vui lòng thử lại sau. Lỗi: ' . $e->getMessage());
        }
    }

    public function payosReturn(Request $request)
    {
        $invoiceId = $request->query('invoice_id');
        $code = $request->query('code');
        $cancel = $request->query('cancel');
        $status = $request->query('status'); // 'PAID' or 'CANCELLED'

        if (!$invoiceId) {
            return redirect()->route('student.invoices.index')->with('error', 'Dữ liệu trả về không hợp lệ.');
        }

        if ($cancel === 'true' || $code !== '00') {
            return redirect()->route('student.invoices.show', $invoiceId)->with('error', 'Giao dịch thanh toán bị hủy hoặc không thành công.');
        }

        if ($code === '00' && $status === 'PAID') {
            $invoice = \App\Models\Invoice::find($invoiceId);
            if ($invoice && $invoice->status !== 'paid') {
                $invoice->status = 'paid';
                $invoice->save();
            }
            return redirect()->route('student.invoices.show', $invoiceId)->with('success', 'Thanh toán thành công qua cổng PayOS!');
        }

        return redirect()->route('student.invoices.show', $invoiceId)->with('warning', 'Đang xử lý thanh toán từ PayOS...');
    }

    public function payosCancel(Request $request)
    {
        $invoiceId = $request->query('invoice_id');
        return redirect()->route('student.invoices.show', $invoiceId)->with('error', 'Thanh toán đã bị người dùng hủy.');
    }

    public function payosWebhook(Request $request)
    {
        $payload = $request->all();

        $PAYOS_CLIENT_ID = env('PAYOS_CLIENT_ID', 'test_client_id');
        $PAYOS_API_KEY = env('PAYOS_API_KEY', 'test_api_key');
        $PAYOS_CHECKSUM_KEY = env('PAYOS_CHECKSUM_KEY', 'test_checksum_key');

        $payOS = new \PayOS\PayOS($PAYOS_CLIENT_ID, $PAYOS_API_KEY, $PAYOS_CHECKSUM_KEY);

        try {
            $data = $payOS->verifyPaymentWebhookData($payload);

            if ($data['code'] == '00') {
                // Find invoice corresponding to this orderCode
                // Order code was generated as: intval($invoiceId . rand(100, 999))
                // We could search for an invoice by looking at the DB or extracting it. Let's just catch the success response without doing too much parsing since we can't reliably go from orderCode back to invoiceId unless we do a regex substring.
                $orderCodeStr = (string) $data['orderCode'];
                $invoiceId = substr($orderCodeStr, 0, -3); // we appended 3 random digits

                if ($invoiceId) {
                    $invoice = \App\Models\Invoice::find((int) $invoiceId);
                    if ($invoice && $invoice->status !== 'paid') {
                        $invoice->status = 'paid';
                        $invoice->save();
                    }
                }
            }

            return response()->json([
                "error" => 0,
                "message" => "Ok",
                "data" => null
            ]);
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::error('Webhook error: ' . $th->getMessage());
            return response()->json([
                "error" => 0,
                "message" => "Ignored or invalid",
                "data" => null
            ]);
        }
    }
}
