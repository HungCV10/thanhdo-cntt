@php
    $sitePhilosophy  = \App\Models\SiteSetting::get('philosophy', 'Trí – Năng – Nhân – Hòa');
    $siteAddress     = \App\Models\SiteSetting::get('address', 'Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội');
    $sitePhone       = \App\Models\SiteSetting::get('phone', '(+84) 934 078 668 | (024) 3386 1601');
    $siteEmail       = \App\Models\SiteSetting::get('email', 'daihocthanhdo@thanhdouni.edu.vn');
    $siteWebsite     = \App\Models\SiteSetting::get('website', 'https://thanhdo.edu.vn');
    $siteWebsiteHost = preg_replace('#^https?://#', '', rtrim((string) $siteWebsite, '/'));
@endphp
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'Cổng thông tin Khoa Công nghệ thông tin') – Trường Đại học Thành Đô</title>
    <meta name="description" content="@yield('description', 'Cổng thông tin điện tử Khoa Công nghệ thông tin – Trường Đại học Thành Đô (thanhdo.edu.vn). Đào tạo Kỹ sư CNTT (Mã ngành 7480201): Khoa học Dữ liệu & Hệ thống Thông tin.')">
    <meta name="keywords" content="@yield('keywords', 'Khoa CNTT, Đại học Thành Đô, Thanh Do University, TDU, Khoa học dữ liệu, Hệ thống thông tin, 7480201')">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', 'Khoa Công nghệ thông tin – Trường Đại học Thành Đô')">
    <meta property="og:description" content="@yield('og_description', 'Cổng thông tin điện tử Khoa Công nghệ thông tin – Trường Đại học Thành Đô.')">
    <meta property="og:image" content="@yield('og_image', 'https://thanhdo.edu.vn/wp-content/themes/ThanhDoUniversary/images/logo.svg')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="vi_VN">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-thanhdo.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800" x-data="{ mobileMenu: false }">

    {{-- ===== 1. TOP INSTITUTIONAL BAR (1 dòng cân đối, gọn gàng chuẩn thanhdo.edu.vn) ===== --}}
    <div class="bg-[#002855] text-slate-200 text-xs border-b border-white/10">
        <div class="container flex items-center justify-between h-9 gap-4">
            <div class="flex items-center gap-3 min-w-0 truncate">
                <a href="{{ $siteWebsite }}" target="_blank" rel="noopener" class="hover:text-white flex items-center gap-1.5 font-semibold text-[#fbbf24] shrink-0">
                    <i class="fa-solid fa-building-columns text-[11px]"></i>
                    <span>Trường Đại học Thành Đô ({{ $siteWebsiteHost }})</span>
                </a>
                <span class="text-white/20 hidden md:inline">|</span>
                <span class="hidden md:inline text-slate-300 truncate">
                    Triết lý giáo dục: <strong class="text-white font-semibold">{{ $sitePhilosophy }}</strong>
                </span>
            </div>

            <div class="flex items-center gap-3.5 shrink-0 text-slate-300">
                <span class="hidden xl:inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-[#f37021] text-[11px]"></i>
                    <span>{{ $siteAddress }}</span>
                </span>
                <span class="hidden xl:inline text-white/20">|</span>
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-phone text-[#fbbf24] text-[11px]"></i>
                    <span>{{ $sitePhone }}</span>
                </span>
                <span class="hidden lg:inline text-white/20">|</span>
                <a href="mailto:{{ $siteEmail }}" class="hidden lg:inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <i class="fa-regular fa-envelope text-[#fbbf24] text-[11px]"></i>
                    <span>{{ $siteEmail }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ===== 2. MAIN UNIVERSITY FACULTY HEADER (Cân đối biểu tượng Hoa sen Thành Đô, Tên Khoa & Cụm thông tin/Tìm kiếm) ===== --}}
    <div class="bg-white border-b border-slate-200">
        <div class="container py-4 sm:py-5">
            <div class="flex items-center justify-between gap-6">

                {{-- Cụm nhận diện Khoa CNTT - Trường Đại học Thành Đô --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 sm:gap-4 group min-w-0">
                    {{-- Cắt gọn phần biểu tượng Hoa sen cam của logo.svg (loại bỏ khoảng trắng của phần chữ trắng ẩn trên nền sáng) --}}
                    <div class="w-12 sm:w-14 h-12 sm:h-14 overflow-hidden flex items-center justify-start shrink-0">
                        <img src="https://thanhdo.edu.vn/wp-content/themes/ThanhDoUniversary/images/logo.svg"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo-thanhdo.svg') }}';"
                             alt="Logo Trường Đại học Thành Đô"
                             class="h-12 sm:h-14 w-auto max-w-none object-left object-contain group-hover:scale-[1.03] transition-transform">
                    </div>
                    <div class="border-l-2 border-slate-200 pl-3.5 sm:pl-4 min-w-0">
                        <div class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#f37021] truncate">
                            Trường Đại học Thành Đô • Thanh Do University
                        </div>
                        <div class="text-lg sm:text-2xl font-extrabold text-[#003876] uppercase tracking-tight leading-tight mt-0.5">
                            Khoa Công nghệ thông tin
                        </div>
                        <div class="text-xs font-medium text-slate-500 mt-0.5 truncate">
                            Đào tạo Kỹ sư (Mã ngành 7480201): Khoa học Dữ liệu &amp; Hệ thống Thông tin
                        </div>
                    </div>
                </a>

                {{-- Cụm Thông tin Học vụ & Tìm kiếm bên phải cân đối --}}
                <div class="hidden lg:flex items-center gap-6 shrink-0">
                    <div class="hidden xl:flex items-center gap-5 pr-6 border-r border-slate-200 text-xs">
                        <div>
                            <div class="text-slate-400 font-medium">Chương trình Kỹ sư</div>
                            <div class="font-bold text-[#003876] mt-0.5">150 Tín chỉ (4 năm)</div>
                        </div>
                        <div class="pl-5 border-l border-slate-200">
                            <div class="text-slate-400 font-medium">Học kỳ Doanh nghiệp</div>
                            <div class="font-bold text-[#f37021] mt-0.5">Mô hình WILL (20 TC)</div>
                        </div>
                    </div>

                    <form action="{{ route('posts.index') }}" method="GET" class="flex items-center w-64 xl:w-72 border border-slate-300 rounded overflow-hidden bg-slate-50 focus-within:bg-white focus-within:border-[#003876] transition-colors">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Tìm kiếm tin tức, chuyên đề..."
                               class="w-full bg-transparent px-3.5 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none">
                        <button type="submit"
                                class="px-3.5 py-2 bg-[#003876] hover:bg-[#f37021] text-white transition-colors shrink-0"
                                aria-label="Tìm kiếm">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </form>
                </div>

                {{-- Mobile Menu Button --}}
                <button @click="mobileMenu = !mobileMenu"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-[#003876] text-white shrink-0"
                        aria-label="Mở menu">
                    <i class="fa-solid" :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== 3. STICKY ACADEMIC NAVIGATION BAR (Đồng nhất, không lặp 2 nút Trang chủ lệch màu) ===== --}}
    <header class="bg-[#003876] sticky top-0 z-50 shadow-sm border-b-2 border-[#f37021]">
        <div class="container">
            <nav class="hidden lg:flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('home') }}"
                       class="nav-link flex items-center gap-2 {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fa-solid fa-house text-[11px] opacity-90"></i>
                        <span>Trang chủ</span>
                    </a>
                    <a href="{{ route('about') }}"
                       class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        Giới thiệu Khoa
                    </a>
                    <a href="{{ route('curriculum') }}"
                       class="nav-link {{ request()->routeIs('curriculum') ? 'active' : '' }}">
                        Chương trình Đào tạo
                    </a>
                    <a href="{{ route('posts.index') }}"
                       class="nav-link {{ request()->routeIs('posts.*') || request()->routeIs('events.*') ? 'active' : '' }}">
                        Tin tức &amp; Sự kiện
                    </a>
                    <a href="{{ route('research.index') }}"
                       class="nav-link {{ request()->routeIs('research.*') ? 'active' : '' }}">
                        Nghiên cứu Khoa học
                    </a>
                    <a href="{{ route('projects.index') }}"
                       class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        Đồ án Thadoer
                    </a>
                    <a href="{{ route('partners.index') }}"
                       class="nav-link {{ request()->routeIs('partners.*') ? 'active' : '' }}">
                        Học kỳ Doanh nghiệp
                    </a>
                </div>

                <a href="{{ route('contact') }}"
                   class="nav-link flex items-center gap-1.5 {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <i class="fa-regular fa-envelope text-[#fbbf24]"></i>
                    <span>Liên hệ Khoa</span>
                </a>
            </nav>

            {{-- Mobile Dropdown Menu --}}
            <div x-show="mobileMenu" x-collapse style="display: none" class="lg:hidden py-3 border-t border-white/15">
                <form action="{{ route('posts.index') }}" method="GET" class="px-3 pb-3 mb-2 border-b border-white/15">
                    <div class="relative">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Tìm kiếm tin tức, chuyên đề..."
                               class="w-full bg-white border border-white/20 rounded-md pl-3.5 pr-9 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none">
                        <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#003876]" aria-label="Tìm kiếm">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </div>
                </form>
                <div class="flex flex-col divide-y divide-white/10 text-sm">
                    <a href="{{ route('home') }}" class="py-2.5 px-3 text-white font-semibold hover:bg-white/10">Trang chủ</a>
                    <a href="{{ route('about') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Giới thiệu Khoa</a>
                    <a href="{{ route('curriculum') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Chương trình Đào tạo (150 tín chỉ)</a>
                    <a href="{{ route('posts.index') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Tin tức &amp; Sự kiện</a>
                    <a href="{{ route('research.index') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Nghiên cứu Khoa học</a>
                    <a href="{{ route('projects.index') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Đồ án Sinh viên (Thadoer)</a>
                    <a href="{{ route('partners.index') }}" class="py-2.5 px-3 text-white/90 hover:bg-white/10">Học kỳ Doanh nghiệp (WILL)</a>
                    <a href="{{ route('contact') }}" class="py-2.5 px-3 text-[#fbbf24] font-semibold hover:bg-white/10">Liên hệ Khoa</a>
                </div>
            </div>
        </div>
    </header>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===== 4. INSTITUTIONAL FOOTER CHUẨN THANHDO.EDU.VN ===== --}}
    <footer class="bg-[#002b5c] text-slate-300 border-t-4 border-[#f37021] mt-12">
        <div class="container py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">

                {{-- Cột 1 (5 cols): Logo & Thông tin đơn vị --}}
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3.5 mb-4">
                        <img src="https://thanhdo.edu.vn/wp-content/themes/ThanhDoUniversary/images/logo.svg"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo-thanhdo.svg') }}';"
                             alt="Logo Trường Đại học Thành Đô"
                             class="h-12 w-auto object-contain shrink-0">
                        <div class="border-l border-white/20 pl-3.5">
                            <div class="text-white font-extrabold text-sm sm:text-base uppercase tracking-tight">KHOA CÔNG NGHỆ THÔNG TIN</div>
                            <div class="text-xs text-[#fbbf24] font-medium mt-0.5">Triết lý giáo dục: {{ $sitePhilosophy }}</div>
                        </div>
                    </div>
                    <ul class="space-y-2.5 text-sm text-slate-300 mt-4">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-[#f37021] mt-1 w-4 shrink-0"></i>
                            <span><strong>Địa chỉ:</strong> {{ $siteAddress }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-building text-[#f37021] w-4 shrink-0"></i>
                            <span><strong>Đơn vị thực hành:</strong> Phòng Samsung – Thành Đô Lab &amp; Trung tâm Lab CNTT</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-[#f37021] w-4 shrink-0"></i>
                            <span><strong>Hotline:</strong> {{ $sitePhone }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-[#f37021] w-4 shrink-0"></i>
                            <span><strong>Email:</strong> {{ $siteEmail }} | <strong>Web:</strong> {{ $siteWebsiteHost }}</span>
                        </li>
                    </ul>
                </div>

                {{-- Cột 2 (3 cols): Chuyên mục Đào tạo & KHCN --}}
                <div class="lg:col-span-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider pb-2 mb-4 border-b border-white/15">
                        Đào tạo &amp; Học thuật
                    </h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Giới thiệu Khoa CNTT (Từ 2004)</a></li>
                        <li><a href="{{ route('curriculum') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Ngành Khoa học Dữ liệu</a></li>
                        <li><a href="{{ route('curriculum') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Ngành Hệ thống Thông tin</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Đồ án Thadoer &amp; Thado Techfest</a></li>
                        <li><a href="{{ route('research.index') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Đề tài Nghiên cứu Khoa học</a></li>
                        <li><a href="{{ route('partners.index') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-angle-right text-xs mr-1.5 text-[#f37021]"></i>Học kỳ Doanh nghiệp (WILL)</a></li>
                    </ul>
                </div>

                {{-- Cột 3 (4 cols): Liên kết hệ thống Nhà trường --}}
                <div class="lg:col-span-4">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider pb-2 mb-4 border-b border-white/15">
                        Hệ sinh thái Đại học Thành Đô
                    </h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="https://thanhdo.edu.vn" target="_blank" rel="noopener" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-arrow-up-right-from-square text-xs mr-1.5 text-[#fbbf24]"></i>Cổng thông tin Trường Đại học Thành Đô</a></li>
                        <li><a href="https://thanhdo.edu.vn/nganh-cong-nghe-thong-tin" target="_blank" rel="noopener" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-graduation-cap text-xs mr-1.5 text-[#fbbf24]"></i>Thông tin Ngành CNTT (Mã ngành 7480201)</a></li>
                        <li><a href="{{ route('partners.index') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-solid fa-globe text-xs mr-1.5 text-[#fbbf24]"></i>Chương trình Liên kết 2+2 ĐH Tongmyong (Hàn Quốc)</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[#fbbf24] transition-colors"><i class="fa-regular fa-envelope text-xs mr-1.5 text-[#fbbf24]"></i>Liên hệ Văn phòng Khoa CNTT</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="bg-[#001f42] py-4 border-t border-white/10 text-xs text-slate-400">
            <div class="container flex flex-col sm:flex-row items-center justify-between gap-2">
                <p>© {{ date('Y') }} Bản quyền thuộc về <strong>Khoa Công nghệ thông tin – Trường Đại học Thành Đô (thanhdo.edu.vn)</strong>.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('sitemap') }}" class="hover:text-white">Sơ đồ trang (Sitemap)</a>
                    <span>|</span>
                    <a href="{{ route('contact') }}" class="hover:text-white">Liên hệ</a>
                </div>
            </div>
        </div>
    </footer>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
