@extends('layouts.main')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-bed me-2"></i>Đăng ký Phòng Nội trú</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('student.registration.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="building_id" class="form-label fw-bold">Chọn Tòa nhà (*)</label>
                            <select class="form-select @error('building_id') is-invalid @enderror" id="building_id"
                                name="building_id" required>
                                <option value="">-- Chọn Tòa nhà --</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                        {{ $building->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('building_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="room_type_id" class="form-label fw-bold">Loại phòng (*)</label>
                            <select class="form-select @error('room_type_id') is-invalid @enderror" id="room_type_id"
                                name="room_type_id" required>
                                <option value="">-- Chọn Loại phòng --</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} - {{ number_format($type->base_price) }}đ/tháng
                                    </option>
                                @endforeach
                            </select>
                            @error('room_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label fw-bold">Ngày bắt đầu (*)</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}"
                                    required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="duration_months" class="form-label fw-bold">Thời hạn (Tháng) (*)</label>
                                <select class="form-select @error('duration_months') is-invalid @enderror"
                                    id="duration_months" name="duration_months" required>
                                    <option value="1">1 Tháng</option>
                                    <option value="3">3 Tháng</option>
                                    <option value="6" selected>6 Tháng (1 học kỳ)</option>
                                    <option value="12">12 Tháng</option>
                                </select>
                                @error('duration_months')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2 fw-bold text-uppercase">Gửi Hồ sơ Đăng
                                ký</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('form').addEventListener('submit', function() {
            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang xử lý...';
        });
    </script>
@endsection