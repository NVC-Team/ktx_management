<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KTX') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fe;
            /* Lighter, modern background */
            color: #334155;
        }

        /* ----- Sidebar Styling ----- */
        #sidebar-wrapper {
            background: #ffffff !important;
            /* Switch to modern light sidebar */
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.04);
            transition: margin 0.3s ease-in-out;
            z-index: 1000;
            border-right: 1px solid #f1f5f9;
        }

        .sidebar-heading {
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #4f46e5;
            /* Indigo accent */
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1.5rem !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .list-group-item {
            border: none;
            padding: 0.85rem 1.5rem;
            font-weight: 600;
            color: #64748b !important;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 0.75rem;
            margin: 0.25rem 1rem;
        }

        .list-group-item i {
            font-size: 1.1rem;
            transition: transform 0.2s;
        }

        .list-group-item:hover,
        .list-group-item.active {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            transform: translateX(4px);
        }

        .list-group-item:hover i,
        .list-group-item.active i {
            transform: scale(1.1);
            color: #ffffff !important;
        }

        /* ----- Navbar Styling ----- */
        .navbar {
            background-color: transparent !important;
            border-bottom: none !important;
            backdrop-filter: blur(10px);
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
            position: relative;
            z-index: 1050;
        }

        .navbar .btn-light {
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
        }

        .navbar .btn-light:hover {
            color: #4f46e5;
            background-color: #f8fafc;
        }

        .dropdown-toggle {
            border-radius: 2rem !important;
            padding: 0.5rem 1.25rem !important;
            font-weight: 600 !important;
            color: #334155 !important;
            transition: all 0.2s;
        }

        .dropdown-toggle:hover {
            background-color: #f8fafc !important;
        }

        /* ----- Dashboard Cards & Soft UI ----- */
        .card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02) !important;
            background: #ffffff;
            transition: box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.04) !important;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Card Widgets */
        .card-widget {
            border-radius: 1.25rem;
            border: none;
            color: white;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-widget:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.04) !important;
        }

        .card-widget::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            filter: blur(10px);
        }

        .card-widget i.bg-icon {
            position: absolute;
            right: 5%;
            bottom: -5%;
            font-size: 5rem;
            opacity: 0.15;
            transform: rotate(-15deg);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        }

        /* ----- Buttons ----- */
        .btn {
            border-radius: 0.75rem;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
            transform: translateY(-2px);
        }

        /* ----- Table Enhancements ----- */
        .table {
            color: #475569 !important;
            vertical-align: middle;
        }

        .table-light {
            background-color: #f8fafc !important;
        }

        .table-light th {
            font-weight: 700;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        #wrapper.toggled #sidebar-wrapper {
            margin-left: -260px;
        }

        .page-title {
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" style="min-width: 260px; max-width: 260px; min-height: 100vh;">
            <div class="sidebar-heading fs-5 text-center">
                <div
                    class="w-8 h-8 rounded bg-indigo-600 text-white d-flex align-items-center justify-content-center shadow-lg shadow-indigo-500/30">
                    <i class="fa-solid fa-building" style="font-size: 0.9rem;"></i>
                </div>
                <span>KTX</span>
            </div>

            <div class="list-group list-group-flush my-4">
                <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-2">Menu</div>

                @role('admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i><span>Tổng quan</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i><span>Quản lý người dùng</span>
                </a>
                <a href="{{ route('admin.settings.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-sliders-h"></i><span>Cấu hình phí</span>
                </a>
                @endrole

                @role('manager')
                <a href="{{ route('manager.dashboard') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i><span>Tổng quan</span>
                </a>
                <a href="{{ route('manager.buildings.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.buildings.*') ? 'active' : '' }}">
                    <i class="fas fa-city"></i><span>Tòa nhà</span>
                </a>
                <a href="{{ route('manager.rooms.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.rooms.*') ? 'active' : '' }}">
                    <i class="fas fa-door-open"></i><span>Phòng & Giường</span>
                </a>
                <a href="{{ route('manager.contracts.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.contracts.*') ? 'active' : '' }}">
                    <i class="fas fa-file-signature"></i><span>Hợp đồng</span>
                </a>
                <a href="{{ route('manager.billing.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.billing.*') ? 'active' : '' }}">
                    <i class="fas fa-bolt"></i><span>Chỉ số Điện/Nước</span>
                </a>
                <a href="{{ route('manager.maintenance.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('manager.maintenance.*') ? 'active' : '' }}">
                    <i class="fas fa-screwdriver-wrench"></i><span>Sửa chữa</span>
                </a>
                @endrole

                @role('student')
                <a href="{{ route('student.dashboard') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i><span>Thống kê</span>
                </a>
                <a href="{{ route('student.registration.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('student.registration.*') ? 'active' : '' }}">
                    <i class="fas fa-bed"></i><span>Đăng ký Phòng</span>
                </a>
                <a href="{{ route('student.contracts.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('student.contracts.*') ? 'active' : '' }}">
                    <i class="fas fa-file-contract"></i><span>Hợp đồng</span>
                </a>
                <a href="{{ route('student.invoices.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('student.invoices.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i><span>Hóa đơn của tôi</span>
                </a>
                <a href="{{ route('student.maintenance.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('student.maintenance.*') ? 'active' : '' }}">
                    <i class="fas fa-toolbox"></i><span>Báo lỗi CSVC</span>
                </a>
                @endrole
            </div>

            <div class="mt-auto p-4 mx-3 mb-4 rounded-xl bg-indigo-50 border border-indigo-100 text-center">
                <i class="fa-solid fa-circle-question text-indigo-500 mb-2 text-xl"></i>
                <p class="text-xs text-indigo-800 font-medium mb-2">Cần trợ giúp?</p>
                <button class="btn btn-sm btn-light w-100 fw-bold text-indigo-600 rounded-lg shadow-sm"
                    style="font-size: 0.8rem;">Xem Dữ liệu</button>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100" style="background-color: #f4f7fe; min-height: 100vh;">
            <nav class="navbar navbar-expand-lg px-4 pt-3">
                <div class="d-flex justify-content-between w-100 align-items-center">
                    <button class="btn btn-light shadow-sm" id="menu-toggle"><i class="fas fa-bars"></i></button>

                    <div class="d-flex align-items-center gap-3">
                        <!-- Notification Bell (Mock) -->
                        <div class="dropdown me-3">
                            <button
                                class="btn btn-white position-relative rounded-circle d-flex align-items-center justify-content-center"
                                type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                                style="width: 42px; height: 42px; border: 1px solid #e2e8f0; background: white;">
                                <i class="fas fa-bell text-secondary"></i>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white"
                                        style="font-size: 0.6rem;">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-4 p-0"
                                aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px;">
                                <div
                                    class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light rounded-top-4">
                                    <h6 class="mb-0 fw-bold text-slate-700">Thông báo</h6>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <form action="{{ route('notifications.markAllRead') }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0"
                                                style="font-size: 0.8rem;">Đánh dấu đã đọc</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                                    @forelse(Auth::user()->notifications as $notification)
                                        <a href="{{ $notification->data['url'] ?? '#' }}"
                                            class="list-group-item list-group-item-action p-3 {{ $notification->unread() ? 'bg-indigo-50' : '' }}">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6
                                                    class="mb-1 text-sm fw-bold {{ $notification->unread() ? 'text-indigo-700' : 'text-slate-600' }}">
                                                    {{ $notification->data['title'] ?? 'Thông báo' }}
                                                </h6>
                                            </div>
                                            <p class="mb-1 text-slate-500" style="font-size: 0.8rem;">
                                                {{ $notification->data['message'] ?? '' }}
                                            </p>
                                            <small class="text-muted"
                                                style="font-size: 0.7rem;">{{ $notification->created_at->diffForHumans() }}</small>
                                        </a>
                                    @empty
                                        <div class="p-4 text-center text-muted">
                                            <i class="fas fa-bell-slash fs-4 mb-2 text-slate-300"></i>
                                            <p class="mb-0" style="font-size: 0.85rem;">Không có thông báo nào</p>
                                        </div>
                                    @endforelse
                                </div>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-white shadow-sm dropdown-toggle d-flex align-items-center gap-2"
                                type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false"
                                style="background:#fff; border: 1px solid #e2e8f0;">
                                <div class="rounded-circle bg-indigo-100 text-indigo-700 d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 28px; height: 28px; font-size: 0.8rem;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="text-start lh-sm">
                                    <div class="fw-bold text-slate-800" style="font-size: 0.85rem;">
                                        {{ Auth::user()->name }}
                                    </div>
                                    <small class="text-muted fw-normal"
                                        style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role) }}</small>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-4"
                                aria-labelledby="dropdownMenuButton1">
                                <li><a class="dropdown-item py-2 fw-medium text-slate-700"
                                        href="{{ route('profile.edit') }}"><i
                                            class="fas fa-user-circle me-2 text-slate-400"></i>Hồ sơ</a></li>
                                <li>
                                    <hr class="dropdown-divider border-slate-100">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 fw-medium text-danger"><i
                                                class="fas fa-sign-out-alt me-2"></i>Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-4 py-3">
                <!-- MAIN INJECT CONTENT -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function (e) {
            e.preventDefault();
            document.getElementById("wrapper").classList.toggle("toggled");
        });

        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#4f46e5'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#ef4444'
                });
            @endif

                @if($errors->any())
                    let errorHtml = '<ul class="text-start" style="margin-bottom: 0;">';
                    @foreach ($errors->all() as $error)
                        errorHtml += '<li>{{ $error }}</li>';
                    @endforeach
                    errorHtml += '</ul>';

                    Swal.fire({
                        icon: 'error',
                        title: 'Vui lòng kiểm tra lại',
                        html: errorHtml,
                        confirmButtonColor: '#ef4444'
                    });
                @endif
        });
    </script>
</body>

</html>