<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán Giả Lập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .payment-box {
            max-width: 500px;
            margin: 50px auto;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="payment-box card shadow">
            <div class="card-header bg-primary text-white text-center py-4">
                <h3 class="mb-0"><i class="fas fa-credit-card me-2"></i>CỔNG THANH TOÁN VNPAY</h3>
                <p class="mb-0 text-white-50"><small>(Môi trường Giả lập/Sandbox)</small></p>
            </div>
            <div class="card-body p-4 text-center">

                <h5 class="text-muted mb-3">Thông tin Đơn hàng</h5>
                <h1 class="text-danger fw-bold mb-4">{{ number_format($amount) }} VNĐ</h1>

                <div class="bg-light p-3 rounded mb-4 text-start">
                    <p class="mb-1"><strong>Mã Hóa đơn:</strong> #{{ str_pad($invoiceId, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="mb-0"><strong>Nội dung:</strong> Thanh toán tiền KTX kỳ này</p>
                </div>

                <p class="text-muted small mb-4">Vui lòng chọn kết quả thanh toán giả lập để tiếp tục.</p>

                <form action="{{ route('student.payment.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="invoice_id" value="{{ $invoiceId }}">

                    <div class="d-grid gap-3">
                        <button type="submit" name="status" value="success" class="btn btn-success btn-lg">
                            <i class="fas fa-check-circle me-2"></i>Giả lập Thanh toán Thành công
                        </button>

                        <button type="submit" name="status" value="failed" class="btn btn-outline-danger">
                            <i class="fas fa-times-circle me-2"></i>Hủy thanh toán (Thất bại)
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center text-muted small py-3 bg-white">
                Hệ thống Quản lý KTX Sinh viên &copy; {{ date('Y') }}
            </div>
        </div>
    </div>

</body>

</html>