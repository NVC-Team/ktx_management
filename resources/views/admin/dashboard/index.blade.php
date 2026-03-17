@extends('layouts.main')

@section('content')
    <div class="row mb-5 align-items-center">
        <div class="col-12 col-md-6">
            <h2 class="page-title mb-1">Tổng quan Hệ thống</h2>
            <p class="text-muted mb-0">Theo dõi trạng thái và số liệu KTX trực tiếp.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.dashboard.export') }}"
                class="btn btn-white shadow-sm border-0 d-inline-flex align-items-center gap-2 me-2">
                <i class="fa-solid fa-download text-muted"></i> Xuất báo cáo
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus"></i> Quản lý người dùng
            </a>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-widget bg-gradient-primary h-100">
                <i class="fas fa-users bg-icon"></i>
                <div class="card-body p-4">
                    <p class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        Tổng Sinh Viên / Users</p>
                    <h2 class="display-4 fw-bolder mb-2">
                        {{ $totalUsers }}
                    </h2>
                    <p class="mb-0 text-white"><i class="fas fa-arrow-up me-1"></i> Tăng 12% so với tháng trước</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget bg-gradient-success h-100">
                <i class="fas fa-building bg-icon"></i>
                <div class="card-body p-4">
                    <p class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        Tổng Tòa Nhà</p>
                    <h2 class="display-4 fw-bolder mb-2">{{ $totalBuildings }}</h2>
                    <p class="mb-0 text-white"><i class="fas fa-check-circle me-1"></i> Hoạt động ổn định</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget bg-gradient-warning h-100">
                <i class="fas fa-file-invoice-dollar bg-icon"></i>
                <div class="card-body p-4">
                    <p class="text-white text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">Hóa
                        đơn chờ thu</p>
                    <h2 class="display-4 fw-bolder mb-2">{{ $unpaidInvoicesCount }}
                    </h2>
                    <p class="mb-0 text-white fw-medium">Cần xử lý trong tuần này</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Layout bảng & Biểu đồ -->
    <div class="row g-4">
        <!-- Danh sách thao tác gần đây -->
        <div class="col-md-8">
            <div class="card h-100">
                <div
                    class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="mb-0 fw-bold">Người dùng mới đăng ký</h5>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light fs-7">Xem tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-light table-borderless mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Tên</th>
                                    <th>Email</th>
                                    <th>Vai trò</th>
                                    <th class="text-end pe-4">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $user)
                                    <tr>
                                        <td class="ps-4 fw-bold">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle bg-indigo-100 text-indigo-700 d-flex align-items-center justify-content-center fw-bold"
                                                    style="width: 32px; height: 32px;">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                {{ $user->name }}
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'manager' ? 'primary' : 'success') }} rounded-pill px-3 py-2">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.users.index') }}"
                                                class="btn btn-sm btn-light text-primary rounded-circle"
                                                style="width:32px;height:32px;padding:0;line-height:30px;"><i
                                                    class="fa-solid fa-pen"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Chưa có người dùng nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Biểu đồ nhỏ giả lập -->
        <div class="col-md-4">
            <div class="card h-100 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold">Tình trạng phòng</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center py-5">
                    <div class="position-relative d-flex justify-content-center align-items-center mb-4">
                        <svg viewBox="0 0 36 36" style="width: 160px; height: 160px;">
                            <!-- Background Circle -->
                            <path class="circle-bg" stroke="#f1f5f9" stroke-width="3" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Progress Circle -->
                            @php
                                $percent = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;
                            @endphp
                            <path class="circle" stroke="#4f46e5" stroke-width="3" stroke-dasharray="{{$percent}}, 100"
                                stroke-linecap="round" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="position-absolute text-center mt-1">
                            <h3 class="fw-bolder mb-0" style="color: #4f46e5;">{{$percent}}%</h3>
                            <small class="text-muted" style="font-size: 0.7rem;">Đã thuê</small>
                        </div>
                    </div>
                    <div class="w-100 px-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fs-7"><i class="fa-solid fa-circle text-indigo-500 me-2"
                                    style="font-size:8px;"></i> Đã thuê</span>
                            <span class="fw-bold">{{$occupiedBeds}}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fs-7"><i class="fa-solid fa-circle text-slate-200 me-2"
                                    style="font-size:8px;"></i> Còn trống</span>
                            <span class="fw-bold">{{$totalBeds - $occupiedBeds}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection