@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Yêu cầu Sửa chữa</h2>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Gửi Yêu cầu Mới</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.maintenance.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Phòng của bạn</label>
                            <select name="room_id" class="form-select" required>
                                @php
                                    $contract = auth()->user()->contracts()->whereIn('status', ['active', 'pending'])->latest()->first();
                                @endphp
                                @if($contract && $contract->bed)
                                    <option value="{{ $contract->bed->room_id }}">Phòng
                                        {{ $contract->bed->room->name ?? 'N/A' }}
                                    </option>
                                @else
                                    <option value="">Bạn chưa có phòng</option>
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vấn đề</label>
                            <input type="text" name="title" class="form-control" placeholder="VD: Hỏng bóng đèn, Rò nước..."
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tải lên hình ảnh (Tùy chọn)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary w-100" {{ !$contract ? 'disabled' : '' }}>Gửi Yêu
                            Cầu</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Lịch sử Yêu cầu</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ngày gửi</th>
                                    <th>Vấn đề</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <strong>{{ $req->title }}</strong>
                                            <p class="text-muted small mb-1">{{ $req->description }}</p>
                                            @if($req->image_path)
                                                <a href="{{ Storage::url($req->image_path) }}" target="_blank"
                                                    class="badge bg-light text-primary border text-decoration-none">
                                                    <i class="fas fa-image me-1"></i> Xem ảnh
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status == 'pending')
                                                <span class="badge bg-warning text-dark">Chờ xử lý</span>
                                            @elseif($req->status == 'processing')
                                                <span class="badge bg-info">Đang sửa</span>
                                            @else
                                                <span class="badge bg-success">Hoàn thành</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Bạn chưa có yêu cầu sửa chữa nào.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection