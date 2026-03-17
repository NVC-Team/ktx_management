<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hệ Thống Quản Lý Ký Túc Xá</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-slate-50 text-slate-900 selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <nav class="absolute top-0 w-full z-50 py-6 px-6 lg:px-12 flex justify-between items-center bg-transparent">
        <div class="flex items-center gap-2">
            <div
                class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-500/30">
                <i class="fa-solid fa-building"></i>
            </div>
            <span class="text-xl font-bold tracking-tight text-slate-800">KTX</span>
        </div>

        <div>
            @if (Route::has('login'))
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Dashboard <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">
                            Đăng nhập
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="text-sm font-medium bg-indigo-600 text-white px-5 py-2.5 rounded-full hover:bg-indigo-700 transition-all shadow-md shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
                                Đăng ký
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative overflow-hidden pt-32 pb-20 lg:pt-48 lg:pb-32 min-h-screen flex items-center">
        <!-- Background decorative elements -->
        <div class="absolute inset-y-0 left-0 w-1/2 bg-gradient-to-br from-indigo-50 to-white -z-10"></div>
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-30 bg-gradient-to-tr from-indigo-300 to-purple-300 rounded-[100%] blur-3xl -z-10">
        </div>

        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                <!-- Content -->
                <div class="max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 font-medium text-sm mb-6 border border-indigo-100">
                        <span class="flex h-2 w-2 rounded-full bg-indigo-600"></span>
                        Hệ thống phiên bản 2.0
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight text-slate-900 mb-6 leading-[1.1]">
                        Quản lý Ký túc xá <br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Thông
                            minh hơn</span>
                    </h1>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed max-w-xl">
                        Giải pháp toàn diện giúp tự động hóa quy trình quản lý phòng, điện nước, hợp đồng và hóa đơn.
                        Nâng cao trải nghiệm cho cả ban quản lý và sinh viên.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="inline-flex justify-center items-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-1">
                                Đi đến Dashboard <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex justify-center items-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-1">
                                Đăng nhập ngay
                            </a>
                            <a href="#features"
                                class="inline-flex justify-center items-center gap-2 bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-xl font-semibold hover:bg-slate-50 transition-all hover:-translate-y-1">
                                Tìm hiểu thêm
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Hero Image/Graphic -->
                <div class="relative lg:ml-10">
                    <div
                        class="relative p-2 bg-white/40 backdrop-blur-xl ring-1 ring-white/50 rounded-3xl shadow-2xl overflow-hidden shadow-indigo-500/10">
                        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                            <!-- Simulated Dashboard UI in Hero -->
                            <div class="bg-slate-50 border-b border-slate-100 px-4 py-3 flex items-center gap-2">
                                <div class="flex gap-1.5">
                                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100/50">
                                        <div class="text-indigo-600 mb-2"><i class="fa-solid fa-users text-xl"></i>
                                        </div>
                                        <div class="text-sm text-slate-500 font-medium">Tổng sinh viên</div>
                                        <div class="text-2xl font-bold text-slate-800">1,240</div>
                                    </div>
                                    <div class="bg-purple-50 rounded-xl p-4 border border-purple-100/50">
                                        <div class="text-purple-600 mb-2"><i class="fa-solid fa-bed text-xl"></i></div>
                                        <div class="text-sm text-slate-500 font-medium">Giường trống</div>
                                        <div class="text-2xl font-bold text-slate-800">85</div>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-indigo-500 w-3/4"></div>
                                    </div>
                                    <div class="h-2 w-4/5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-purple-500 w-1/2"></div>
                                    </div>
                                    <div class="h-2 w-full bg-slate-100 rounded-full mt-6"></div>
                                    <div class="h-2 w-2/3 bg-slate-100 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Decorative floating widgets -->
                    <div
                        class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-4 shadow-xl border border-slate-100 flex items-center gap-4 animate-[bounce_3s_ease-in-out_infinite]">
                        <div
                            class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-xl">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-800">Phòng A102</div>
                            <div class="text-xs text-slate-500">Đã thanh toán</div>
                        </div>
                    </div>

                    <div
                        class="absolute -top-6 -right-6 bg-white rounded-2xl p-4 shadow-xl border border-slate-100 flex items-center gap-4 animate-[bounce_4s_ease-in-out_infinite]">
                        <div
                            class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-800">Hóa đơn điện</div>
                            <div class="text-xs text-slate-500">Đã chốt tháng 3</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 bg-white">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Tính năng nổi bật</h2>
                <p class="text-slate-600">Mọi công cụ bạn cần để quản lý ký túc xá hiệu quả, tiết kiệm thời gian và minh
                    bạch số liệu.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:shadow-indigo-500/5 hover:-translate-y-1 transition-all duration-300 cursor-default group">
                    <div
                        class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 text-2xl mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Quản lý Phòng & Giường</h3>
                    <p class="text-slate-600 leading-relaxed">Theo dõi chi tiết trạng thái từng giường, phòng, tòa nhà
                        trực quan. Dễ dàng sắp xếp sinh viên vào phòng trống.</p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:shadow-indigo-500/5 hover:-translate-y-1 transition-all duration-300 cursor-default group">
                    <div
                        class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 text-2xl mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Thanh toán & Hóa đơn</h3>
                    <p class="text-slate-600 leading-relaxed">Tự động tính toán chi phí phòng, điện nước và sinh hoạt.
                        Quản lý trạng thái thanh toán minh bạch, nhanh chóng.</p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:shadow-indigo-500/5 hover:-translate-y-1 transition-all duration-300 cursor-default group">
                    <div
                        class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 text-2xl mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-tools"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Báo cáo Sự cố</h3>
                    <p class="text-slate-600 leading-relaxed">Sinh viên báo cáo hư hỏng thiết bị trực tuyến. Ban quản lý
                        tiếp nhận, điều phối sửa chữa và cập nhật tiến độ.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-indigo-50 py-20 border-y border-indigo-100">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-6">Sẵn sàng trải nghiệm quản lý dễ dàng?</h2>
            @auth
                <a href="{{ url('/dashboard') }}"
                    class="inline-flex justify-center items-center bg-indigo-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg hover:shadow-indigo-500/40">
                    Truy cập trang quản trị
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex justify-center items-center bg-indigo-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg hover:shadow-indigo-500/40">
                    Bắt đầu ngay
                </a>
            @endauth
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white py-8 border-t border-slate-200">
        <div class="container mx-auto px-6 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} KTX. All rights reserved. Built with Laravel & Tailwind CSS.
        </div>
    </footer>

</body>

</html>