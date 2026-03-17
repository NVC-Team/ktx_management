@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Quản lý Hợp đồng</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <ul class="nav nav-tabs mb-4" id="contractTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending"
                        type="button" role="tab" aria-selected="true">
                        Chờ duyệt
                        @if($pendingCount > 0)
                            <span class="badge bg-danger ms-1">{{ $pendingCount }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="active-tab" data-bs-toggle="tab" data-bs-target="#active"
                        type="button" role="tab" aria-selected="false">
                        Đang hoạt động
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="contractTabsContent">
                <!-- Tab Chờ duyệt -->
                <div class="tab-pane fade show active" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Phòng - Tòa</th>
                                    <th>Giường</th>
                                    <th>Thời hạn</th>
                                    <th>Ngày tạo</th>
                                    <th class="text-end">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingContracts as $contract)
                                    <tr>
                                        <td class="fw-bold">{{ $contract->user->name }}</td>
                                        <td>{{ $contract->bed->room->name }} ({{ $contract->bed->room->building->name }})</td>
                                        <td>{{ $contract->bed->bed_number }}</td>
                                        <td>{{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }} -
                                            {{ \Carbon\Carbon::parse($contract->end_date)->format('d/m/Y') }}
                                        </td>
                                        <td>{{ $contract->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('manager.contracts.approve', $contract->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Duyệt hợp đồng"><i
                                                        class="fas fa-check me-1"></i> Duyệt</button>
                                            </form>
                                            <form action="{{ route('manager.contracts.cancel', $contract->id) }}" method="POST"
                                                class="d-inline-block"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn từ chối hợp đồng này?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" title="Từ chối"><i
                                                        class="fas fa-times"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Không có hợp đồng nào đang chờ duyệt
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab Đang hoạt động -->
                <div class="tab-pane fade" id="active" role="tabpanel" aria-labelledby="active-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Phòng - Tòa</th>
                                    <th>Giường</th>
                                    <th>Thời hạn</th>
                                    <th>Giá Thuê/Tháng</th>
                                    <th class="text-end">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeContracts as $contract)
                                    <tr>
                                        <td class="fw-bold">{{ $contract->user->name }}</td>
                                        <td>{{ $contract->bed->room->name }} ({{ $contract->bed->room->building->name }})</td>
                                        <td>{{ $contract->bed->bed_number }}</td>
                                        <td>{{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }} - <span
                                                class="text-danger fw-bold">{{ \Carbon\Carbon::parse($contract->end_date)->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="text-success fw-bold">{{ number_format($contract->room_price_at_signing) }}đ
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#viewContractModal{{ $contract->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form action="{{ route('manager.contracts.cancel', $contract->id) }}" method="POST"
                                                class="d-inline-block"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy/kết thúc hợp đồng này?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Kết thúc/Hủy"><i class="fas fa-ban"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Không có hợp đồng nào đang hoạt động
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals for Active Contracts -->
    @foreach($activeContracts as $contract)
        <div class="modal fade" id="viewContractModal{{ $contract->id }}" tabindex="-1"
            aria-labelledby="viewContractModalLabel{{ $contract->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="viewContractModalLabel{{ $contract->id }}">Chi tiết Hợp đồng</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <strong class="text-muted d-block mb-1">Sinh viên</strong>
                            <div class="fw-bold fs-5">{{ $contract->user->name }}</div>
                            <div class="text-muted small">{{ $contract->user->email }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong class="text-muted d-block mb-1">Khu vực</strong>
                                <div class="fw-medium">{{ $contract->bed->room->building->name }}</div>
                            </div>
                            <div class="col-6">
                                <strong class="text-muted d-block mb-1">Phòng / Giường</strong>
                                <div class="fw-medium">P.{{ $contract->bed->room->name }} / G.{{ $contract->bed->bed_number }}
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong class="text-muted d-block mb-1">Ngày bắt đầu</strong>
                                <div class="fw-medium">{{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-6">
                                <strong class="text-muted d-block mb-1">Ngày kết thúc</strong>
                                <div class="fw-medium text-danger">
                                    {{ \Carbon\Carbon::parse($contract->end_date)->format('d/m/Y') }}</div>
                            </div>
                        </div>
                        <div>
                            <strong class="text-muted d-block mb-1">Giá Thuê Thỏa Thuận</strong>
                            <div class="fw-bold text-success fs-5">{{ number_format($contract->room_price_at_signing) }}đ /
                                tháng</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection