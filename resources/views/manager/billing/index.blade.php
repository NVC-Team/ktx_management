@extends('layouts.main')

@section('content')
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">Chốt Điện/Nước & Hóa Đơn</h2>
            <p class="text-muted">Tính toán và phát hành hóa đơn phòng, điện, nước hàng tháng cho sinh viên</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="card bg-primary text-white d-inline-block py-2 px-3 shadow-sm rounded-pill">
                <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Kỳ hiện tại: Tháng
                    {{ \Carbon\Carbon::now()->format('m/Y') }}</h6>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Form Phát hành Hóa đơn -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 border-top border-primary border-4 h-100">
                <div class="card-header bg-white p-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-file-invoice-dollar text-primary me-2"></i>Chốt Điện/Nước
                    </h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted mb-4">Hệ thống sẽ lấy chỉ số điện nước trong tháng và tự động tính toán tổng phí cho từng
                        sinh viên đang có hợp đồng trong kỳ đó.</p>

                    <div class="alert alert-info small py-2">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>Lưu ý:</strong> Chỉ sinh viên có hợp đồng bắt đầu <strong>trước hoặc trong tháng chốt</strong> mới được tính phí.
                    </div>

                    <form action="{{ route('manager.billing.generate') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="billing_month" class="form-label fw-bold">Chọn tháng chốt cước</label>
                            <input type="month" class="form-control form-control-lg" id="billing_month" name="billing_month"
                                value="{{ date('Y-m') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold"
                            onclick="return confirm('Bạn có chắc chắn muốn chốt điện/nước và phát hành hóa đơn cho tháng này?');">
                            <i class="fas fa-cogs me-2"></i>Tính Toán & Tạo Hóa Đơn
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danh sách Hóa đơn -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i>Danh sách hóa đơn</h5>
                        <div class="d-flex align-items-center gap-2">
                            <!-- Bộ lọc theo tháng -->
                            <form action="{{ route('manager.billing.index') }}" method="GET" class="d-flex align-items-center gap-2">
                                <label for="filter_month" class="form-label mb-0 text-nowrap small fw-bold">Lọc tháng:</label>
                                <select name="month" id="filter_month" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
                                    <option value="">Tất cả tháng</option>
                                    @if(isset($availableMonths))
                                        @foreach($availableMonths as $m)
                                            <option value="{{ $m }}" {{ (isset($filterMonth) && $filterMonth == $m) ? 'selected' : '' }}>
                                                Tháng {{ \Carbon\Carbon::parse($m . '-01')->format('m/Y') }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </form>
                            <!-- Nút Refresh -->
                            <a href="{{ route('manager.billing.index') }}" class="btn btn-outline-secondary btn-sm" title="Làm mới">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Kỳ cước</th>
                                    <th>Sinh viên</th>
                                    <th>Phòng</th>
                                    <th>Tiền phòng</th>
                                    <th>Tiền điện/nước</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $invoice)
                                    <tr>
                                        <td class="ps-4 fw-bold text-secondary">
                                            Tháng {{ \Carbon\Carbon::parse($invoice->billing_month)->format('m/Y') }}
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $invoice->user->name }}</span>
                                        </td>
                                        <td>{{ $invoice->contract ? $invoice->contract->bed->room->name : 'N/A' }}</td>
                                        <td>{{ number_format($invoice->room_fee) }}đ</td>
                                        <td>{{ number_format($invoice->utility_fee) }}đ</td>
                                        <td class="fw-bold text-danger">{{ number_format($invoice->total_amount) }}đ</td>
                                        <td>
                                            @if($invoice->status == 'paid')
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Đã thu</span>
                                            @else
                                                <span class="badge bg-danger"><i class="fas fa-clock me-1"></i>Chưa nộp</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Chưa có dữ liệu hóa đơn nào.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">
                        Hiển thị {{ $recentInvoices->firstItem() ?? 0 }}-{{ $recentInvoices->lastItem() ?? 0 }}
                        / {{ $recentInvoices->total() }} hóa đơn
                    </span>
                    {{ $recentInvoices->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection