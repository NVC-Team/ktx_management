@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Hóa đơn của tôi</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($invoices->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kỳ cước</th>
                                <th>Mã HĐ</th>
                                <th>Tiền phòng</th>
                                <th>Tiền điện nước</th>
                                <th>Tổng cộng</th>
                                <th>Hạn nộp</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                                <tr>
                                    <td class="fw-bold">{{ \Carbon\Carbon::parse($invoice->billing_month)->format('m/Y') }}</td>
                                    <td>#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ number_format($invoice->room_fee) }}đ</td>
                                    <td>{{ number_format($invoice->utility_fee) }}đ</td>
                                    <td class="fw-bold text-danger">{{ number_format($invoice->total_amount) }}đ</td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($invoice->status == 'paid')
                                            <span class="badge bg-success">Đã thanh toán</span>
                                        @else
                                            <span class="badge bg-danger">Chưa thanh toán</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('student.invoices.show', $invoice->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $invoices->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                    <p class="text-muted fs-5">Bạn chưa có hóa đơn nào.</p>
                </div>
            @endif
        </div>
    </div>
@endsection