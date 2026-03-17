@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Yêu cầu Sửa chữa</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Người gửi</th>
                            <th>Phòng/Tòa nhà</th>
                            <th>Vấn đề</th>
                            <th>Ngày gửi</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Xử lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td>
                                    <strong>{{ $req->user->name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $req->user->email ?? '' }}</small>
                                </td>
                                <td>
                                    @if($req->room)
                                        P.{{ $req->room->room_number }} - {{ $req->room->building->name ?? '' }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $req->title }}</strong>
                                    <p class="mb-1 small text-muted">{{ $req->description }}</p>
                                    @if($req->image_path)
                                        <a href="{{ Storage::url($req->image_path) }}" target="_blank"
                                            class="badge bg-light text-primary border text-decoration-none">
                                            <i class="fas fa-image me-1"></i> Ảnh đính kèm
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($req->status == 'pending')
                                        <span class="badge bg-warning text-dark">Chờ xử lý</span>
                                    @elseif($req->status == 'processing')
                                        <span class="badge bg-info">Đang sửa</span>
                                    @else
                                        <span class="badge bg-success">Đã giải quyết</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($req->status !== 'resolved')
                                        <form action="{{ route('manager.maintenance.resolve', $req->id) }}" method="POST"
                                            class="d-inline-block"
                                            onsubmit="return confirm('Xác nhận đã xử lý xong yêu cầu này?');">
                                            @csrf
                                            <input type="hidden" name="status" value="resolved">
                                            <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i>
                                                Xong</button>
                                        </form>
                                    @endif
                                    @if($req->status == 'pending')
                                        <form action="{{ route('manager.maintenance.resolve', $req->id) }}" method="POST"
                                            class="d-inline-block">
                                            @csrf
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="btn btn-sm btn-info"><i class="fas fa-wrench"></i> Đang
                                                làm</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Không có yêu cầu sửa chữa nào</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
@endsection