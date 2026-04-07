@extends('layouts.main')

@section('content')
    {{-- Header --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>Tổng quan Hệ thống
            </h2>
            <p class="text-muted mb-0">Theo dõi toàn bộ hoạt động KTX theo thời gian thực.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.dashboard.export') }}" class="btn btn-outline-primary me-2">
                <i class="fas fa-download me-1"></i>Xuất báo cáo
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                <i class="fas fa-users-cog me-1"></i>Quản lý người dùng
            </a>
        </div>
    </div>

    {{-- Row 1: Key Metrics --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #4f46e5 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold mb-1">Tổng sinh viên</div>
                            <div class="fs-2 fw-bolder text-dark">{{ $totalStudents }}</div>
                            <div class="small text-success">
                                <i class="fas fa-user-plus me-1"></i>+{{ $newStudentsThisMonth }} tháng này
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                            <i class="fas fa-user-graduate text-white fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #059669 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold mb-1">Tỷ lệ lấp đầy</div>
                            <div class="fs-2 fw-bolder text-dark">{{ $occupancyRate }}%</div>
                            <div class="small text-muted">
                                <i class="fas fa-bed me-1"></i>{{ $occupiedBeds }}/{{ $totalBeds }} giường
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #059669, #10b981);">
                            <i class="fas fa-building text-white fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold mb-1">Doanh thu tháng</div>
                            <div class="fs-2 fw-bolder text-dark">{{ number_format($currentMonthRevenue / 1000000, 1) }}M</div>
                            <div class="small {{ $revenueChange >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $revenueChange >= 0 ? 'up' : 'down' }} me-1"></i>{{ abs($revenueChange) }}% so tháng trước
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                            <i class="fas fa-chart-line text-white fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef4444 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold mb-1">Nợ tồn</div>
                            <div class="fs-2 fw-bolder text-danger">{{ number_format($totalUnpaid / 1000000, 1) }}M</div>
                            <div class="small text-muted">
                                <i class="fas fa-file-invoice me-1"></i>{{ $unpaidCount }} hóa đơn chưa thu
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #ef4444, #f87171);">
                            <i class="fas fa-exclamation-circle text-white fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Revenue Chart + Payment Donut --}}
    <div class="row g-4 mb-4">
        {{-- Revenue Bar Chart --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-chart-bar text-primary me-2"></i>Doanh thu 6 tháng gần đây</h6>
                    <span class="badge bg-light text-muted border">
                        Tổng: <strong class="text-success">{{ number_format($totalRevenue) }}đ</strong>
                    </span>
                </div>
                <div class="card-body d-flex align-items-end gap-2 pt-4 pb-3" style="min-height: 260px;">
                    @foreach($monthlyRevenue as $mr)
                        @php
                            $height = $maxRevenue > 0 ? max(8, ($mr['amount'] / $maxRevenue) * 180) : 8;
                            $isCurrentMonth = $mr['label'] === \Carbon\Carbon::now()->format('m/Y');
                        @endphp
                        <div class="flex-fill text-center d-flex flex-column align-items-center justify-content-end">
                            <div class="small fw-bold mb-1 {{ $mr['amount'] > 0 ? 'text-dark' : 'text-muted' }}" style="font-size: 0.65rem;">
                                {{ $mr['amount'] > 0 ? number_format($mr['amount'] / 1000000, 1) . 'M' : '0' }}
                            </div>
                            <div class="rounded-top-3 w-100 mx-1"
                                style="height: {{ $height }}px; max-width: 60px;
                                background: {{ $isCurrentMonth ? 'linear-gradient(180deg, #4f46e5, #7c3aed)' : 'linear-gradient(180deg, #c7d2fe, #a5b4fc)' }};
                                border-radius: 6px 6px 0 0; transition: height 0.8s ease;"
                                title="{{ number_format($mr['amount']) }}đ"></div>
                            <div class="small text-muted mt-2 fw-bold" style="font-size: 0.7rem;">{{ $mr['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Payment Rate Donut --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-chart-pie text-success me-2"></i>Thu phí tháng {{ \Carbon\Carbon::parse($currentMonth . '-01')->format('m/Y') }}</h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <div class="position-relative d-flex justify-content-center align-items-center mb-3">
                        <svg viewBox="0 0 36 36" style="width: 130px; height: 130px; transform: rotate(-90deg);">
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#f1f5f9" stroke-width="3" />
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#059669" stroke-width="3"
                                stroke-dasharray="{{ $paymentRate }}, 100" stroke-linecap="round"
                                style="transition: stroke-dasharray 1s ease;" />
                        </svg>
                        <div class="position-absolute text-center">
                            <h3 class="fw-bolder mb-0" style="color: #059669;">{{ $paymentRate }}%</h3>
                            <small class="text-muted" style="font-size: 0.65rem;">Đã thu</small>
                        </div>
                    </div>
                    <div class="w-100 px-2">
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded" style="background: #f0fdf4;">
                            <span class="small"><i class="fas fa-circle text-success me-2" style="font-size:7px;"></i>Đã thu</span>
                            <span class="fw-bold text-success small">{{ $currentMonthPaid }}/{{ $currentMonthInvoices }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background: #fef2f2;">
                            <span class="small"><i class="fas fa-circle text-danger me-2" style="font-size:7px;"></i>Chưa thu</span>
                            <span class="fw-bold text-danger small">{{ $currentMonthInvoices - $currentMonthPaid }}/{{ $currentMonthInvoices }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Building Stats + Contracts Overview --}}
    <div class="row g-4 mb-4">
        {{-- Building Occupancy --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-city text-primary me-2"></i>Lấp đầy theo Tòa nhà</h6>
                </div>
                <div class="card-body py-3">
                    @foreach($buildingStats as $building)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="fw-bold small">{{ $building->name }}</span>
                                    <span class="badge bg-light text-muted border ms-2" style="font-size:0.65rem;">{{ $building->rooms_count }} phòng</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold small {{ $building->rate > 80 ? 'text-danger' : ($building->rate > 50 ? 'text-warning' : 'text-success') }}">
                                        {{ $building->rate }}%
                                    </span>
                                    <span class="text-muted" style="font-size:0.7rem;"> ({{ $building->occupied_beds }}/{{ $building->total_beds }})</span>
                                </div>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                @php
                                    $barColor = $building->rate > 80 ? 'linear-gradient(90deg, #ef4444, #f87171)' : ($building->rate > 50 ? 'linear-gradient(90deg, #f59e0b, #fbbf24)' : 'linear-gradient(90deg, #059669, #34d399)');
                                @endphp
                                <div class="progress-bar" role="progressbar"
                                    style="width: {{ $building->rate }}%; background: {{ $barColor }}; border-radius: 4px; transition: width 1s ease;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Contract & System Summary --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-clipboard-list text-warning me-2"></i>Tổng hợp hệ thống</h6>
                </div>
                <div class="card-body py-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 rounded-3" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff);">
                                <div class="fs-3 fw-bolder" style="color: #4f46e5;">{{ $activeContracts }}</div>
                                <div class="small text-muted fw-bold">HĐ hoạt động</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 rounded-3" style="background: linear-gradient(135deg, #fefce8, #fef9c3);">
                                <div class="fs-3 fw-bolder" style="color: #f59e0b;">{{ $pendingContracts }}</div>
                                <div class="small text-muted fw-bold">HĐ chờ duyệt</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 rounded-3" style="background: linear-gradient(135deg, #fef2f2, #fee2e2);">
                                <div class="fs-3 fw-bolder text-danger">{{ $expiringContracts }}</div>
                                <div class="small text-muted fw-bold">HĐ sắp hết hạn</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 rounded-3" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                                <div class="fs-3 fw-bolder text-success">{{ $availableBeds }}</div>
                                <div class="small text-muted fw-bold">Giường trống</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #f8fafc;">
                        <div class="small">
                            <i class="fas fa-tools text-danger me-2"></i>
                            <span class="fw-bold">{{ $pendingMaintenance }}</span> yêu cầu sửa chữa đang chờ
                        </div>
                        <div class="small">
                            <i class="fas fa-user-shield text-primary me-2"></i>
                            <span class="fw-bold">{{ $totalManagers }}</span> quản lý
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 4: Recent Users --}}
    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-user-clock text-primary me-2"></i>Người dùng đăng ký gần đây</h6>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tên</th>
                                    <th>Email</th>
                                    <th>Vai trò</th>
                                    <th>Ngày tham gia</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $user)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                                    style="width:36px;height:36px;font-size:13px;background:linear-gradient(135deg,{{ $user->role == 'admin' ? '#ef4444,#f87171' : ($user->role == 'manager' ? '#4f46e5,#7c3aed' : '#059669,#34d399') }});">
                                                    {{ mb_substr($user->name, 0, 1) }}
                                                </div>
                                                <span class="fw-bold">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">{{ $user->email }}</td>
                                        <td>
                                            <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'manager' ? 'primary' : 'success') }} rounded-pill px-3">
                                                {{ $user->role == 'admin' ? 'Admin' : ($user->role == 'manager' ? 'Quản lý' : 'Sinh viên') }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            @if($user->status)
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">
                                                    <i class="fas fa-circle me-1" style="font-size:6px;"></i>Hoạt động
                                                </span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">
                                                    <i class="fas fa-circle me-1" style="font-size:6px;"></i>Tạm khóa
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Chưa có người dùng nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection