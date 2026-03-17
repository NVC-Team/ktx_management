@extends('layouts.main')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="mb-3">
                <a href="{{ route('student.invoices.index') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
                </a>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white p-4 text-center border-bottom">
                    <h3 class="fw-bold text-primary mb-0">HÓA ĐƠN KÝ TÚC XÁ</h3>
                    <p class="text-muted mb-0 mt-2">Kỳ cước: Tháng
                        {{ \Carbon\Carbon::parse($invoice->billing_month)->format('m/Y') }}</p>
                    <p class="mb-0">Mã hóa đơn: #{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted text-uppercase mb-2">Thông tin Sinh viên</h6>
                            <p class="mb-1 fw-bold">{{ $invoice->user->name }}</p>
                            <p class="mb-1">{{ $invoice->user->email }}</p>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <h6 class="text-muted text-uppercase mb-2">Thông tin Phòng</h6>
                            @if($invoice->contract)
                                <p class="mb-1 fw-bold">Tòa: {{ $invoice->contract->bed->room->building->name }} - Phòng:
                                    {{ $invoice->contract->bed->room->name }}</p>
                                <p class="mb-1">Giường: {{ $invoice->contract->bed->bed_number }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Chi tiết khoản thu</th>
                                    <th class="text-end">Thành tiền (VNĐ)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Phí lưu trú</td>
                                    <td class="text-end">{{ number_format($invoice->room_fee) }}</td>
                                </tr>
                                <tr>
                                    <td>Phụ phí (Điện, nước, internet...)</td>
                                    <td class="text-end">{{ number_format($invoice->utility_fee) }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td>TỔNG CỘNG</td>
                                    <td class="text-end text-danger fs-5">{{ number_format($invoice->total_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <p class="mb-0">
                                <strong>Trạng thái:</strong>
                                @if($invoice->status == 'paid')
                                    <span class="badge bg-success fs-6">Đã thanh toán</span>
                                @else
                                        <span class="badge bg-danger fs-6">Chưa thanh toán</span>
                                    <div class="mt-1 text-danger small">Hạn nộp:
                                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</div>
                                @endif
                            </p>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            @if($invoice->status == 'unpaid')
                                <a href="{{ route('student.payment.init', $invoice->id) }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-credit-card me-2"></i>Thanh toán qua PayOS
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection