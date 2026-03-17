@extends('layouts.main')

@section('content')
    <div class="row mb-5 align-items-center">
        <div class="col-12 col-md-6">
            <h2 class="page-title mb-1">Manager Dashboard</h2>
            <p class="text-muted mb-0">Quản lý và điều hành hoạt động ký túc xá hằng ngày.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('manager.contracts.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-file-signature"></i> Duyệt hợp đồng mới
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-widget bg-gradient-info h-100">
                <i class="fas fa-bed bg-icon"></i>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-white-50 text-uppercase fw-bold mb-1"
                            style="font-size: 0.8rem; letter-spacing: 0.5px;">Tổng Giường</p>
                    </div>
                    <div class="d-flex align-items-baseline gap-3 mb-2">
                        <h2 class="display-4 fw-bolder mb-0">{{ $totalBeds }}</h2>
                    </div>
                    <p class="mb-0 text-white fw-medium">Đang có <b class="fw-bold">{{ $availableBeds }}</b>
                        giường trống</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget bg-gradient-warning h-100">
                <i class="fas fa-file-contract bg-icon"></i>
                <div class="card-body p-4">
                    <p class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        Hợp đồng đang có hiệu lực</p>
                    <h2 class="display-4 fw-bolder text-white mb-2">
                        {{ $activeContracts }}
                    </h2>
                    <p class="mb-0 text-white"><i class="fas fa-check-circle me-1"></i> Tự động gia hạn tốt</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget bg-gradient-danger h-100">
                <i class="fas fa-tools bg-icon"></i>
                <div class="card-body p-4">
                    <p class="text-white-50 text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                        Sự cố chờ xử lý</p>
                    <h2 class="display-4 fw-bolder mb-2">
                        {{ $pendingMaintenance }}
                    </h2>
                    <p class="mb-0 text-white fw-medium"><i class="fas fa-hammer me-1"></i> Cần điều phối thợ sửa chữa</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Tasks -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card h-100">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Yêu cầu sửa chữa mới nhất</h5>
                    <a href="{{ route('manager.maintenance.index') }}" class="btn btn-sm btn-light fs-7">Xem tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-light table-borderless mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Phòng</th>
                                    <th>Cơ sở vật chất lỗi</th>
                                    <th>Người báo</th>
                                    <th>Độ ưu tiên</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary">{{ $req->room->name }} -
                                            {{ $req->room->building->name }}
                                        </td>
                                        <td>{{ Str::limit($req->description, 30) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-slate-200 d-flex align-items-center justify-content-center text-slate-600"
                                                    style="width:24px;height:24px;font-size:10px;">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                                <span class="fs-7 text-muted">{{ $req->student->name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-danger rounded-pill px-3">Cao</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">Tuyệt vời, không có sự cố nào chưa
                                            được xử lý! <i class="fa-solid fa-face-smile text-warning ms-1"></i></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="mb-0 fw-bold">Hoạt động Nhanh</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('manager.contracts.index') }}"
                            class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm">
                            <div class="rounded bg-indigo-100 text-indigo-600 p-2"
                                style="width:40px;height:40px;display:flex;align-items:center;justify-content:center">
                                <i class="fs-5 fa-solid fa-file-contract"></i>
                            </div>
                            <div class="lh-1">
                                <div class="fw-bold text-slate-800 mb-1">Duyệt Hợp đồng</div>
                                <small class="text-muted" style="font-size:0.75rem">Xem các hợp đồng sinh viên gửi</small>
                            </div>
                        </a>
                        <a href="{{ route('manager.billing.index') }}"
                            class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm">
                            <div class="rounded bg-amber-100 text-amber-600 p-2"
                                style="width:40px;height:40px;display:flex;align-items:center;justify-content:center">
                                <i class="fs-5 fa-solid fa-bolt"></i>
                            </div>
                            <div class="lh-1">
                                <div class="fw-bold text-slate-800 mb-1">Ghi Điện Nước</div>
                                <small class="text-muted" style="font-size:0.75rem">Chốt số kỳ này cho các phòng</small>
                            </div>
                        </a>
                        <a href="{{ route('manager.rooms.index') }}"
                            class="btn btn-light text-start py-3 d-flex align-items-center gap-3 border shadow-sm">
                            <div class="rounded bg-emerald-100 text-emerald-600 p-2"
                                style="width:40px;height:40px;display:flex;align-items:center;justify-content:center">
                                <i class="fs-5 fa-solid fa-door-open"></i>
                            </div>
                            <div class="lh-1">
                                <div class="fw-bold text-slate-800 mb-1">Quản lý Phòng</div>
                                <small class="text-muted" style="font-size:0.75rem">Cập nhật và sắp xếp giường trống</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection