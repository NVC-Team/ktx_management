@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Quản lý Phòng & Giường</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fas fa-plus me-2"></i>Thêm Phòng
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tên Phòng</th>
                            <th>Tòa Nhà</th>
                            <th>Loại Phòng</th>
                            <th>Giá Gốc</th>
                            <th>Số Giường</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $room)
                            <tr>
                                <td class="fw-bold">{{ $room->name }}</td>
                                <td>{{ $room->building->name }}</td>
                                <td>{{ $room->roomType->name }}</td>
                                <td class="text-success fw-bold">{{ number_format($room->roomType->base_price) }}đ</td>
                                <td>{{ $room->occupied_beds_count ?? 0 }} / {{ $room->roomType->max_occupancy }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#generateBedsModal{{ $room->id }}" title="Quản lý giường">
                                        <i class="fas fa-bed"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                        data-bs-target="#editRoomModal{{ $room->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteRoomModal{{ $room->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.rooms.update', $room->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Cập nhật Phòng</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label">Tên Phòng</label>
                                                    <input type="text" name="name" class="form-control"
                                                        value="{{ $room->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tòa Nhà</label>
                                                    <select name="building_id" class="form-select" required>
                                                        @foreach($buildings as $building)
                                                            <option value="{{ $building->id }}" {{ $room->building_id == $building->id ? 'selected' : '' }}>{{ $building->name }}
                                                                ({{ $building->gender_type == 'male' ? 'Nam' : ($building->gender_type == 'female' ? 'Nữ' : 'Hỗn hợp') }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Loại Phòng</label>
                                                    <select name="room_type_id" class="form-select" required>
                                                        @foreach($roomTypes as $type)
                                                            <option value="{{ $type->id }}" {{ $room->room_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }} (Tối đa
                                                                {{ $type->max_occupancy }} giường)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteRoomModal{{ $room->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.rooms.destroy', $room->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Xác nhận Xóa</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Bạn có chắc chắn muốn xóa phòng <strong>{{ $room->name }}</strong> thuộc tòa
                                                    nhà <strong>{{ $room->building->name }}</strong>?</p>
                                                <p class="text-danger small"><i class="fas fa-exclamation-triangle"></i> Lưu ý:
                                                    Chỉ được xóa khi phòng này không còn giường nào.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-danger">Xóa Vĩnh viễn</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Generate Beds Modal -->
                            <div class="modal fade" id="generateBedsModal{{ $room->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.rooms.generate_beds', $room->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tạo Giường Tự Động</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Bạn đang tạo giường cho phòng <strong>{{ $room->name }}</strong>.</p>
                                                <p>Loại phòng này có sức chứa tối đa:
                                                    <strong>{{ $room->roomType->max_occupancy }} giường</strong>.
                                                </p>
                                                <p>Hệ thống sẽ tự động tạo đủ số giường hiện còn thiếu.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary">Tạo Giường</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Chưa có dữ liệu phòng</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('manager.rooms.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Thêm Phòng mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên Phòng</label>
                            <input type="text" name="name" class="form-control" placeholder="VD: P101" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tòa Nhà</label>
                            <select name="building_id" class="form-select" required>
                                <option value="">-- Chọn tòa nhà --</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->name }}
                                        ({{ $building->gender_type == 'male' ? 'Nam' : ($building->gender_type == 'female' ? 'Nữ' : 'Hỗn hợp') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Loại Phòng</label>
                            <select name="room_type_id" class="form-select" required>
                                <option value="">-- Chọn loại phòng --</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }} (Tối đa {{ $type->max_occupancy }} giường)
                                    </option>
                                @endforeach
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