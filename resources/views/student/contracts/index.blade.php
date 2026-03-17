@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Hợp đồng của tôi</h2>
        <a href="{{ route('student.registration.index') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Đăng ký
            phòng mới</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Phòng - Tòa</th>
                            <th>Giường</th>
                            <th>Thời hạn</th>
                            <th>Giá Thuê/Tháng</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contracts as $contract)
                            <tr>
                                <td>{{ $contract->bed->room->name ?? 'N/A' }}
                                    ({{ $contract->bed->room->building->name ?? 'N/A' }})</td>
                                <td>{{ $contract->bed->bed_number ?? 'N/A' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }} -
                                    <span
                                        class="fw-bold">{{ \Carbon\Carbon::parse($contract->end_date)->format('d/m/Y') }}</span>
                                </td>
                                <td class="text-success fw-bold">{{ number_format($contract->room_price_at_signing) }}đ</td>
                                <td>
                                    @if($contract->status == 'pending')
                                        <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                    @elseif($contract->status == 'active')
                                        <span class="badge bg-success">Đang hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary">Đã hủy/kết thúc</span>
                                    @endif
                                </td>
                                <td>{{ $contract->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-file-contract fa-3x mb-3 text-light"></i>
                                    <p>Bạn chưa có hợp đồng nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection