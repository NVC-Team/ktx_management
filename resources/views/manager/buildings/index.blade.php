@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Quản lý Tòa nhà</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBuildingModal">
            <i class="fas fa-plus me-2"></i>Thêm Tòa nhà
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tên Tòa Nhà</th>
                            <th>Giới tính</th>
                            <th>Số Phòng</th>
                            <th>Người quản lý</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buildings as $building)
                            <tr>
                                <td>{{ $building->id }}</td>
                                <td class="fw-bold">{{ $building->name }}</td>
                                <td>
                                    @if($building->gender_type == 'male')
                                        <span class="badge bg-primary">Nam</span>
                                    @elseif($building->gender_type == 'female')
                                        <span class="badge bg-danger">Nữ</span>
                                    @else
                                        <span class="badge bg-secondary">Hỗn hợp</span>
                                    @endif
                                </td>
                                <td>{{ $building->rooms_count }} phòng</td>
                                <td>{{ $building->manager ? $building->manager->name : 'Chưa phân công' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editBuildingModal{{ $building->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBuildingModal{{ $building->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editBuildingModal{{ $building->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.buildings.update', $building->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Cập nhật Tòa nhà</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label">Tên Tòa nhà</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $building->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dành cho (Giới tính)</label>
                                                    <select name="gender_type" class="form-select" required>
                                                        <option value="male" {{ $building->gender_type == 'male' ? 'selected' : '' }}>Nam</option>
                                                        <option value="female" {{ $building->gender_type == 'female' ? 'selected' : '' }}>Nữ</option>
                                                        <option value="mixed" {{ $building->gender_type == 'mixed' ? 'selected' : '' }}>Hỗn hợp</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteBuildingModal{{ $building->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.buildings.destroy', $building->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Xác nhận Xóa</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Bạn có chắc chắn muốn xóa <strong>{{ $building->name }}</strong>?</p>
                                                <p class="text-danger small"><i class="fas fa-exclamation-triangle"></i> Lưu ý: Chỉ được xóa khi tòa nhà không có phòng nào.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-danger">Xóa Vĩnh viễn</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Chưa có dữ liệu tòa nhà</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $buildings->links() }}
            </div>
        </div>
    </div>

    <!-- Add Building Modal -->
    <div class="modal fade" id="addBuildingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('manager.buildings.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Thêm Tòa nhà mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên Tòa nhà</label>
                            <input type="text" name="name" class="form-control" placeholder="VD: Tòa A1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dành cho (Giới tính)</label>
                            <select name="gender_type" class="form-select" required>
                                <option value="male">Nam</option>
                                <option value="female">Nữ</option>
                                <option value="mixed">Hỗn hợp</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">Thêm mới</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection