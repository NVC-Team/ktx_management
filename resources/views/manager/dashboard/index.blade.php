@extends('layouts.main')

@section('content')
    {{-- Header --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">
                <i class="fas fa-chart-line text-primary me-2"></i>Tổng quan Quản lý
            </h2>
            <p class="text-muted mb-0">Xin chào, <strong>{{ Auth::user()->name }}</strong>! Dưới đây là tình hình KTX hôm nay.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <span class="badge bg-primary rounded-pill fs-6 px-3 py-2">
                <i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::now()->format('d/m/Y - H:i') }}
            </span>
        </div>
    </div>

    {{-- Row 1: Key Metrics --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #4f46e5 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold mb-1">Sinh viên đang ở</div>
                            <div class="fs-2 fw-bolder text-dark">{{ $totalStudents }}</div>
                            <div class="small text-muted">{{ $activeContracts }} hợp đồng hoạt động</div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                            <i class="fas fa-users text-white fs-5"></i>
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
                            <div class="small text-success"><i class="fas fa-bed me-1"></i>{{ $occupiedBeds }}/{{ $totalBeds }} giường</div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #059669, #10b981);">
                            <i class="fas fa-door-open text-white fs-5"></i>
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
                            <div class="text-muted small text-uppercase fw-bold mb-1">Doanh thu tháng này</div>
                            <div class="fs-2 fw-bolder text-dark">{{ number_format($currentMonthRevenue / 1000000, 1) }}M</div>
                            <div class="small {{ $revenueChange >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $revenueChange >= 0 ? 'up' : 'down' }} me-1"></i>{{ abs($revenueChange) }}% so tháng trước
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                            <i class="fas fa-coins text-white fs-5"></i>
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
                            <div class="text-muted small text-uppercase fw-bold mb-1">Chờ xử lý</div>
                            <div class="fs-2 fw-bolder text-dark">{{ $pendingMaintenance + $pendingContracts }}</div>
                            <div class="small text-danger">
                                <i class="fas fa-tools me-1"></i>{{ $pendingMaintenance }} sửa chữa · {{ $pendingContracts }} HĐ
                            </div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #ef4444, #f87171);">
                            <i class="fas fa-exclamation-triangle text-white fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Invoice progress + Building chart --}}
    <div class="row g-4 mb-4">
        {{-- Invoice Payment Progress --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Thu phí tháng {{ \Carbon\Carbon::parse($currentMonth . '-01')->format('m/Y') }}</h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="position-relative d-flex justify-content-center align-items-center mb-3">
                        <svg viewBox="0 0 36 36" style="width: 140px; height: 140px; transform: rotate(-90deg);">
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#f1f5f9" stroke-width="3" />
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#059669" stroke-width="3"
                                stroke-dasharray="{{ $paymentRate }}, 100" stroke-linecap="round"
                                style="transition: stroke-dasharray 1s ease;" />
                        </svg>
                        <div class="position-absolute text-center">
                            <h3 class="fw-bolder mb-0" style="color: #059669;">{{ $paymentRate }}%</h3>
                            <small class="text-muted" style="font-size: 0.7rem;">Đã thu</small>
                        </div>
                    </div>
                    <div class="w-100 px-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded" style="background: #f0fdf4;">
                            <span class="small"><i class="fas fa-circle text-success me-2" style="font-size:8px;"></i>Đã thanh toán</span>
                            <span class="fw-bold text-success">{{ $currentMonthPaid }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded" style="background: #fef2f2;">
                            <span class="small"><i class="fas fa-circle text-danger me-2" style="font-size:8px;"></i>Chưa thanh toán</span>
                            <span class="fw-bold text-danger">{{ $currentMonthUnpaid }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background: #fefce8;">
                            <span class="small"><i class="fas fa-money-bill-wave text-warning me-2"></i>Tổng nợ tồn</span>
                            <span class="fw-bold text-warning">{{ number_format($totalUnpaidAmount) }}đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Building Occupancy --}}
        <div class="col-lg-7">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-building text-primary me-2"></i>Tình trạng lấp đầy theo tòa nhà</h6>
                </div>
                <div class="card-body py-3">
                    @foreach($buildingStats as $building)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="fw-bold">{{ $building->name }}</span>
                                    <span class="text-muted small ms-2">{{ $building->rooms_count }} phòng</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold {{ $building->rate > 80 ? 'text-danger' : ($building->rate > 50 ? 'text-warning' : 'text-success') }}">
                                        {{ $building->rate }}%
                                    </span>
                                    <span class="text-muted small ms-1">({{ $building->occupied_beds }}/{{ $building->total_beds }})</span>
                                </div>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 5px;">
                                @php
                                    $barColor = $building->rate > 80 ? '#ef4444' : ($building->rate > 50 ? '#f59e0b' : '#059669');
                                @endphp
                                <div class="progress-bar" role="progressbar"
                                    style="width: {{ $building->rate }}%; background: {{ $barColor }}; border-radius: 5px; transition: width 1s ease;"
                                    aria-valuenow="{{ $building->rate }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-3 p-3 rounded" style="background: #f8fafc;">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="fs-4 fw-bolder text-primary">{{ $totalBuildings }}</div>
                                <div class="text-muted small">Tòa nhà</div>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bolder text-success">{{ $totalRooms }}</div>
                                <div class="text-muted small">Phòng</div>
                            </div>
                            <div class="col-4">
                                <div class="fs-4 fw-bolder text-warning">{{ $availableBeds }}</div>
                                <div class="text-muted small">Giường trống</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Recent tables --}}
    <div class="row g-4 mb-4">
        {{-- Recent Invoices --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-file-invoice-dollar text-success me-2"></i>Hóa đơn gần đây</h6>
                    <a href="{{ route('manager.billing.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Sinh viên</th>
                                    <th>Phòng</th>
                                    <th>Kỳ</th>
                                    <th class="text-end">Tổng tiền</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $inv)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:32px;height:32px;font-size:12px;background:linear-gradient(135deg,#4f46e5,#7c3aed);">
                                                    {{ mb_substr($inv->user->name, 0, 1) }}
                                                </div>
                                                <span class="fw-bold small">{{ $inv->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="small">{{ $inv->contract ? $inv->contract->bed->room->name : 'N/A' }}</td>
                                        <td class="small text-muted">{{ \Carbon\Carbon::parse($inv->billing_month)->format('m/Y') }}</td>
                                        <td class="text-end fw-bold small text-danger">{{ number_format($inv->total_amount) }}đ</td>
                                        <td class="text-center">
                                            @if($inv->status === 'paid')
                                                <span class="badge bg-success rounded-pill px-2"><i class="fas fa-check me-1"></i>Đã thu</span>
                                            @else
                                                <span class="badge bg-danger rounded-pill px-2"><i class="fas fa-clock me-1"></i>Chưa nộp</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Chưa có hóa đơn nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-bolt text-warning me-2"></i>Thao tác nhanh</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('manager.contracts.index') }}" class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm rounded-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:linear-gradient(135deg,#4f46e5,#7c3aed);">
                                <i class="fas fa-file-contract text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">Duyệt Hợp đồng</div>
                                <small class="text-muted" style="font-size:0.72rem">{{ $pendingContracts }} đang chờ duyệt</small>
                            </div>
                        </a>
                        <a href="{{ route('manager.billing.index') }}" class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm rounded-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:linear-gradient(135deg,#f59e0b,#fbbf24);">
                                <i class="fas fa-bolt text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">Ghi Điện/Nước</div>
                                <small class="text-muted" style="font-size:0.72rem">Chốt số liệu kỳ này</small>
                            </div>
                        </a>
                        <a href="{{ route('manager.rooms.index') }}" class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm rounded-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:linear-gradient(135deg,#059669,#10b981);">
                                <i class="fas fa-door-open text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">Quản lý Phòng</div>
                                <small class="text-muted" style="font-size:0.72rem">{{ $availableBeds }} giường trống</small>
                            </div>
                        </a>
                        <a href="{{ route('manager.maintenance.index') }}" class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm rounded-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:linear-gradient(135deg,#ef4444,#f87171);">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small">Sửa chữa</div>
                                <small class="text-muted" style="font-size:0.72rem">{{ $pendingMaintenance }} yêu cầu chờ</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 4: Maintenance requests --}}
    @if($recentMaintenance->count() > 0)
    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-wrench text-danger me-2"></i>Yêu cầu sửa chữa mới nhất</h6>
                    <a href="{{ route('manager.maintenance.index') }}" class="btn btn-sm btn-outline-danger">Xem tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Phòng</th>
                                    <th>Mô tả sự cố</th>
                                    <th>Người báo</th>
                                    <th>Thời gian</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMaintenance as $req)
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary">{{ $req->room->name }} - {{ $req->room->building->name }}</td>
                                        <td>{{ Str::limit($req->description, 40) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:28px;height:28px;">
                                                    <i class="fas fa-user text-muted" style="font-size:10px;"></i>
                                                </div>
                                                <span class="small">{{ $req->user->name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">{{ $req->created_at->diffForHumans() }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $req->status === 'pending' ? 'warning' : ($req->status === 'resolved' ? 'success' : 'secondary') }} rounded-pill px-2">
                                                {{ $req->status === 'pending' ? 'Chờ xử lý' : ($req->status === 'resolved' ? 'Đã xử lý' : $req->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection