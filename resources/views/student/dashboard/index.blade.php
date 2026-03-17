@extends('layouts.main')

@section('content')
    <div class="row mb-5 align-items-center">
        <div class="col-12 col-md-8">
            <h2 class="page-title mb-1">Trang chủ</h2>
            <p class="text-muted d-flex align-items-center gap-2 mb-0">
                Xin chào, <strong class="text-slate-800">{{ Auth::user()->name }}</strong>
                <span class="badge bg-indigo-100 text-indigo-700 rounded-pill px-3 py-1">Sinh viên KTX</span>
            </p>
        </div>
        <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
            @if(isset($currentContract) && $currentContract)
                <a href="{{ route('student.maintenance.index') }}"
                    class="btn btn-white shadow-sm border text-danger fw-bold d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation"></i> Xin báo lỗi CSVC
                </a>
            @else
                <a href="{{ route('student.registration.index') }}"
                    class="btn btn-primary shadow-sm fw-bold d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-bed"></i> Đăng ký phòng ngay
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Thông tin phòng -->
        <div class="col-md-7 border-0">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex align-items-center gap-3">
                    <div class="bg-indigo-100 text-indigo-600 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="fas fa-home fs-5"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">Thông tin Lưu trú của Bạn</h5>
                </div>
                <div class="card-body px-4 pb-4 pt-1">
                    @if(isset($currentContract) && $currentContract)
                        <div class="bg-slate-50 rounded-4 p-4 border border-slate-100 d-flex flex-column gap-3 mt-3">
                            <div class="row align-items-center">
                                <div class="col-sm-5 text-muted fw-medium fs-7 text-uppercase tracking-wider">Tòa nhà / Phòng
                                </div>
                                <div class="col-sm-7 fw-bold text-slate-800 fs-5 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-building text-indigo-400"></i>
                                    {{ $currentContract->bed->room->building->name }}
                                    <span class="text-slate-300">/</span>
                                    <span class="text-indigo-600">P.{{ $currentContract->bed->room->name }}</span>
                                </div>
                            </div>
                            <hr class="my-1 border-slate-200">
                            <div class="row align-items-center">
                                <div class="col-sm-5 text-muted fw-medium fs-7 text-uppercase tracking-wider">Số Giường</div>
                                <div class="col-sm-7 fw-bold text-slate-800 fs-5 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-bed text-emerald-400"></i> Giường
                                    {{ $currentContract->bed->bed_number }}
                                </div>
                            </div>
                            <hr class="my-1 border-slate-200">
                            <div class="row align-items-center">
                                <div class="col-sm-5 text-muted fw-medium fs-7 text-uppercase tracking-wider">Hiệu lực kết thúc
                                    lúc</div>
                                <div class="col-sm-7 fw-bold text-danger fs-6 d-flex align-items-center gap-2">
                                    <i class="fa-regular fa-calendar-xmark"></i>
                                    {{ \Carbon\Carbon::parse($currentContract->end_date)->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="bg-indigo-50 text-indigo-400 rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                                style="width:80px;height:80px;">
                                <i class="fas fa-bed fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Bạn chưa có chỗ trên hệ thống</h5>
                            <p class="text-muted mb-4">Bạn chưa đăng ký phòng KTX hoặc hợp đồng đã hết hạn. Hãy tiến hành đăng
                                ký lưu trú mới.</p>
                            <a href="{{ route('student.registration.index') }}" class="btn btn-primary px-4 rounded-pill">Tiến
                                hành Đăng ký</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tóm tắt hóa đơn -->
        <div class="col-md-5">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex align-items-center gap-3">
                    <div class="bg-rose-100 text-rose-600 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px; background-color:#ffe4e6; color:#e11d48;">
                        <i class="fas fa-file-invoice-dollar fs-5"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">Hóa đơn chưa thanh toán</h5>
                </div>
                <div class="card-body px-4 pb-4 overflow-auto" style="max-height: 400px;">
                    @if(isset($unpaidInvoices) && count($unpaidInvoices) > 0)
                        <div class="d-flex flex-column gap-3 mt-2">
                            @foreach($unpaidInvoices as $invoice)
                                <div class="bg-white border rounded-4 p-3 shadow-sm hover:shadow transition-all d-flex justify-content-between align-items-center"
                                    style="border-color:#fef2f2 !important;">
                                    <div>
                                        <div class="fw-bold text-slate-800 d-flex align-items-center gap-2 mb-1">
                                            Hóa đơn tháng {{ \Carbon\Carbon::parse($invoice->billing_month)->format('m/Y') }}
                                        </div>
                                        <div class="text-danger fs-7 d-flex align-items-center gap-1 fw-medium">
                                            <i class="fa-regular fa-clock"></i> Hạn:
                                            {{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-1 text-danger fw-bolder">{{ number_format($invoice->total_amount) }}<small
                                                class="text-muted fs-7 ms-1">VNĐ</small></h5>
                                        <a href="{{ route('student.invoices.show', $invoice->id) }}"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold mt-1"
                                            style="font-size:0.7rem;">Thanh toán</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 h-100 d-flex flex-column justify-content-center">
                            <div class="bg-emerald-50 text-emerald-500 rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                                style="width:80px;height:80px;">
                                <i class="fas fa-check-circle fa-3x"></i>
                            </div>
                            <h5 class="fw-bold text-slate-800">Tuyệt vời!</h5>
                            <p class="mb-0 text-muted">Bạn không có hóa đơn nào nợ hoặc chưa thanh toán.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection