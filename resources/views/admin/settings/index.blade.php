@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Cài đặt Hệ thống</h2>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Đơn giá Điện Nước</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Giá Điện (VNĐ/kWh)</label>
                            <input type="number" step="1" name="electricity_rate" class="form-control"
                                value="{{ $rates->electricity_rate ?? 0 }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giá Nước (VNĐ/khối)</label>
                            <input type="number" step="1" name="water_rate" class="form-control"
                                value="{{ $rates->water_rate ?? 0 }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection