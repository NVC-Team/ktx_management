@extends('layouts.main')

@section('content')
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold"><i class="fas fa-bolt text-warning me-2"></i>Chỉ số Điện/Nước & Hóa Đơn</h2>
            <p class="text-muted">Nhập chỉ số điện nước hàng tháng cho từng phòng, sau đó phát hành hóa đơn</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="card bg-primary text-white d-inline-block py-2 px-3 shadow-sm rounded-pill">
                <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Kỳ hiện tại: Tháng
                    {{ \Carbon\Carbon::now()->format('m/Y') }}</h6>
            </div>
        </div>
    </div>

    {{-- Month selector --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form action="{{ route('manager.billing.index') }}" method="GET" class="d-flex align-items-center gap-3 flex-wrap">
                <label for="month" class="form-label mb-0 fw-bold text-nowrap">
                    <i class="fas fa-calendar me-1 text-primary"></i>Chọn tháng:
                </label>
                <input type="month" class="form-control" id="month" name="month"
                    value="{{ $selectedMonth }}" style="max-width: 200px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i>Xem
                </button>
            </form>
        </div>
    </div>

    {{-- Utility rates info --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-start border-warning border-4">
                <div class="card-body py-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="fas fa-bolt text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">Giá điện hiện tại</div>
                        <div class="fs-5 fw-bold text-dark">
                            {{ $electricRate ? number_format($electricRate->unit_price) : '3,500' }} đ/kWh
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-start border-info border-4">
                <div class="card-body py-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="fas fa-tint text-info fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">Giá nước hiện tại</div>
                        <div class="fs-5 fw-bold text-dark">
                            {{ $waterRate ? number_format($waterRate->unit_price) : '20,000' }} đ/m³
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- STEP 1: Enter meter readings --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">
                    <span class="badge bg-primary rounded-circle me-2" style="width: 28px; height: 28px; line-height: 20px;">1</span>
                    <i class="fas fa-edit text-primary me-2"></i>Nhập chỉ số Điện/Nước — Tháng {{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('m/Y') }}
                </h5>
            </div>
            <div>
                <span class="badge bg-success fs-6">{{ $roomsWithUsage }}/{{ $totalRooms }} phòng đã nhập</span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($rooms->count() > 0)
                <form action="{{ route('manager.billing.save_usage') }}" method="POST" id="usageForm">
                    @csrf
                    <input type="hidden" name="billing_month" value="{{ $selectedMonth }}">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="min-width: 120px;">Phòng</th>
                                    <th>Tòa nhà</th>
                                    <th class="text-center">SV trong phòng</th>
                                    <th class="text-center" style="min-width: 130px;">
                                        <i class="fas fa-bolt text-warning me-1"></i>Điện cũ (kWh)
                                    </th>
                                    <th class="text-center" style="min-width: 130px;">
                                        <i class="fas fa-bolt text-danger me-1"></i>Điện mới (kWh)
                                    </th>
                                    <th class="text-center" style="min-width: 130px;">
                                        <i class="fas fa-tint text-info me-1"></i>Nước cũ (m³)
                                    </th>
                                    <th class="text-center" style="min-width: 130px;">
                                        <i class="fas fa-tint text-primary me-1"></i>Nước mới (m³)
                                    </th>
                                    <th class="text-center">Tiêu thụ</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rooms as $index => $room)
                                    @php
                                        $usage = $usages->get($room->id);
                                        $studentCount = $room->beds->flatMap->contracts->count();
                                        $hasUsage = $usage !== null;
                                    @endphp
                                    <tr class="{{ $hasUsage ? 'table-success bg-opacity-10' : '' }}">
                                        <td class="ps-4">
                                            <input type="hidden" name="usages[{{ $index }}][room_id]" value="{{ $room->id }}">
                                            <span class="fw-bold">{{ $room->name }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $room->building->name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary rounded-pill">{{ $studentCount }} SV</span>
                                        </td>
                                        <td class="text-center">
                                            <input type="number" step="1" min="0"
                                                class="form-control form-control-sm text-center electric-old"
                                                name="usages[{{ $index }}][electric_old]"
                                                value="{{ $usage ? $usage->electric_old : '0' }}"
                                                data-row="{{ $index }}">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" step="1" min="0"
                                                class="form-control form-control-sm text-center electric-new"
                                                name="usages[{{ $index }}][electric_new]"
                                                value="{{ $usage ? $usage->electric_new : '0' }}"
                                                data-row="{{ $index }}">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" step="1" min="0"
                                                class="form-control form-control-sm text-center water-old"
                                                name="usages[{{ $index }}][water_old]"
                                                value="{{ $usage ? $usage->water_old : '0' }}"
                                                data-row="{{ $index }}">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" step="1" min="0"
                                                class="form-control form-control-sm text-center water-new"
                                                name="usages[{{ $index }}][water_new]"
                                                value="{{ $usage ? $usage->water_new : '0' }}"
                                                data-row="{{ $index }}">
                                        </td>
                                        <td class="text-center">
                                            <div class="consumption-info" id="consumption-{{ $index }}">
                                                @if($hasUsage)
                                                    <span class="d-block small"><i class="fas fa-bolt text-warning"></i> {{ $usage->electric_new - $usage->electric_old }} kWh</span>
                                                    <span class="d-block small"><i class="fas fa-tint text-info"></i> {{ $usage->water_new - $usage->water_old }} m³</span>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($hasUsage)
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Đã nhập</span>
                                            @else
                                                <span class="badge bg-secondary"><i class="fas fa-clock me-1"></i>Chưa nhập</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 bg-white border-top d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Nhập chỉ số cũ/mới cho tất cả phòng rồi bấm <strong>Lưu chỉ số</strong>.
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">
                            <i class="fas fa-save me-2"></i>Lưu Chỉ Số Điện/Nước
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 d-block text-slate-300"></i>
                    <p class="mb-0">Không có phòng nào có sinh viên đang ở trong tháng này.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- STEP 2: Generate invoices --}}
    <div class="card shadow-sm mb-4 border-top border-success border-4">
        <div class="card-header bg-white p-3">
            <h5 class="mb-0 fw-bold">
                <span class="badge bg-success rounded-circle me-2" style="width: 28px; height: 28px; line-height: 20px;">2</span>
                <i class="fas fa-file-invoice-dollar text-success me-2"></i>Phát Hành Hóa Đơn
            </h5>
        </div>
        <div class="card-body p-4">
            @if($roomsWithUsage === 0)
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Chưa có dữ liệu chỉ số.</strong> Vui lòng nhập chỉ số điện/nước cho các phòng ở Bước 1 trước.
                </div>
            @else
                @if($invoicesExist)
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Hóa đơn tháng <strong>{{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('m/Y') }}</strong> đã được phát hành.
                        Bấm nút bên dưới để tạo thêm cho sinh viên chưa có hóa đơn.
                    </div>
                @else
                    <div class="mb-3">
                        <p class="mb-1 fw-bold text-dark">Sẵn sàng phát hành hóa đơn!</p>
                        <p class="text-muted mb-0 small">
                            Đã có chỉ số điện/nước cho <strong>{{ $roomsWithUsage }}/{{ $totalRooms }}</strong> phòng.
                            Hệ thống sẽ tự tính tiền điện/nước + tiền phòng → tạo hóa đơn cho từng sinh viên.
                        </p>
                    </div>
                @endif
            @endif

            <div class="d-flex gap-3 flex-wrap">
                <form action="{{ route('manager.billing.generate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="billing_month" value="{{ $selectedMonth }}">
                    <button type="submit" class="btn btn-success btn-lg fw-bold px-4 {{ $roomsWithUsage === 0 ? 'disabled' : '' }}"
                        {{ $roomsWithUsage === 0 ? 'disabled' : '' }}
                        onclick="return confirm('Bạn có chắc chắn muốn phát hành hóa đơn tháng này?');">
                        <i class="fas fa-cogs me-2"></i>Tính Toán & Phát Hành Hóa Đơn
                    </button>
                </form>

                @if($invoicesExist)
                    <form action="{{ route('manager.billing.invoices.destroy_month') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="billing_month" value="{{ $selectedMonth }}">
                        <button type="submit" class="btn btn-outline-danger btn-lg fw-bold"
                            onclick="return confirm('Xóa TẤT CẢ hóa đơn chưa thanh toán của tháng này? Hành động này không thể hoàn tác!');">
                            <i class="fas fa-trash me-2"></i>Xóa Tất Cả Hóa Đơn Tháng Này
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Invoice list --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i>Danh sách hóa đơn đã phát hành</h5>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('manager.billing.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                        <label for="invoice_month" class="form-label mb-0 text-nowrap small fw-bold">Lọc tháng:</label>
                        <select name="invoice_month" id="invoice_month" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
                            <option value="">Tất cả tháng</option>
                            @foreach($availableMonths as $m)
                                <option value="{{ $m }}" {{ (isset($filterMonth) && $filterMonth == $m) ? 'selected' : '' }}>
                                    Tháng {{ \Carbon\Carbon::parse($m . '-01')->format('m/Y') }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('manager.billing.index', ['month' => $selectedMonth]) }}" class="btn btn-outline-secondary btn-sm" title="Làm mới">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Kỳ cước</th>
                            <th>Sinh viên</th>
                            <th>Phòng</th>
                            <th>Tiền phòng</th>
                            <th>Tiền điện/nước</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentInvoices as $invoice)
                            <tr>
                                <td class="ps-4 fw-bold text-secondary">
                                    Tháng {{ \Carbon\Carbon::parse($invoice->billing_month)->format('m/Y') }}
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $invoice->user->name }}</span>
                                </td>
                                <td>{{ $invoice->contract ? $invoice->contract->bed->room->name : 'N/A' }}</td>
                                <td>{{ number_format($invoice->room_fee) }}đ</td>
                                <td>{{ number_format($invoice->utility_fee) }}đ</td>
                                <td class="fw-bold text-danger">{{ number_format($invoice->total_amount) }}đ</td>
                                <td>
                                    @if($invoice->status == 'paid')
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Đã thu</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-clock me-1"></i>Chưa nộp</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($invoice->status !== 'paid')
                                        <form action="{{ route('manager.billing.invoice.destroy', $invoice->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Xóa hóa đơn của {{ $invoice->user->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa hóa đơn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Chưa có hóa đơn nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                Hiển thị {{ $recentInvoices->firstItem() ?? 0 }}-{{ $recentInvoices->lastItem() ?? 0 }}
                / {{ $recentInvoices->total() }} hóa đơn
            </span>
            {{ $recentInvoices->links() }}
        </div>
    </div>

    {{-- Live calculation script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const electricRate = {{ $electricRate ? $electricRate->unit_price : 3500 }};
            const waterRate = {{ $waterRate ? $waterRate->unit_price : 20000 }};

            function updateConsumption(row) {
                const eOld = parseFloat(document.querySelector(`.electric-old[data-row="${row}"]`).value) || 0;
                const eNew = parseFloat(document.querySelector(`.electric-new[data-row="${row}"]`).value) || 0;
                const wOld = parseFloat(document.querySelector(`.water-old[data-row="${row}"]`).value) || 0;
                const wNew = parseFloat(document.querySelector(`.water-new[data-row="${row}"]`).value) || 0;

                const eUsed = Math.max(0, eNew - eOld);
                const wUsed = Math.max(0, wNew - wOld);

                const el = document.getElementById(`consumption-${row}`);
                if (eNew > 0 || wNew > 0) {
                    el.innerHTML = `
                        <span class="d-block small"><i class="fas fa-bolt text-warning"></i> ${eUsed} kWh</span>
                        <span class="d-block small"><i class="fas fa-tint text-info"></i> ${wUsed} m³</span>
                    `;
                } else {
                    el.innerHTML = '<span class="text-muted small">—</span>';
                }
            }

            document.querySelectorAll('.electric-old, .electric-new, .water-old, .water-new').forEach(input => {
                input.addEventListener('input', function() {
                    updateConsumption(this.dataset.row);
                });
            });
        });
    </script>
@endsection