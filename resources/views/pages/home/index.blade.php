@extends('layouts.app')

@section('title', 'Khoa Công nghệ thông tin – Trường Đại học Thành Đô')
@section('description', 'Cổng thông tin điện tử chính thức Khoa Công nghệ thông tin – Trường Đại học Thành Đô (thanhdo.edu.vn). Đào tạo Kỹ sư CNTT (Mã ngành 7480201): Khoa học Dữ liệu và Hệ thống Thông tin.')

@php
    $resolveImg = function (?string $path, string $fallback = 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg') {
        if (! $path || str_ends_with(strtolower($path), '.png')) {
            return $fallback;
        }
        return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://']) ? $path : asset('storage/' . $path);
    };
@endphp

@section('content')

{{-- ===== 1. BANNER SLIDER ĐỘNG TỰ ĐỘNG CHẠY (CHUẨN PHONG CÁCH THANHDO.EDU.VN) ===== --}}
@php
    $heroSlides = [
        [
            'img'      => asset('storage/tdu-official/thanhdo-img-2.jpg'),
            'fallback' => 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg',
            'kicker'   => 'Khoa Công nghệ thông tin • Mã ngành Kỹ sư 7480201',
            'title'    => 'Đào tạo Kỹ sư Khoa học Dữ liệu & Hệ thống Thông tin gắn kết thực tiễn',
            'desc'     => 'Chương trình 150 tín chỉ tích hợp Học kỳ Doanh nghiệp (WILL) và thực hành chuyên sâu tại Phòng Samsung – Thành Đô Lab.',
            'btn1_txt' => 'Chương trình đào tạo',
            'btn1_url' => route('curriculum'),
            'btn2_txt' => 'Giới thiệu Khoa →',
            'btn2_url' => route('about'),
        ],
        [
            'img'      => asset('storage/tdu-official/thanhdo-img-3.jpg'),
            'fallback' => 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg',
            'kicker'   => 'Học kỳ Doanh nghiệp (WILL) • 20 Tín chỉ Thực chiến',
            'title'    => 'Trải nghiệm Môi trường Công nghệ tại Samsung, LG Display, FPT & Viettel',
            'desc'     => 'Sinh viên thực tập hưởng lương 3–6 tháng và tham gia Company Tour tại các tập đoàn công nghệ lớn ngay từ năm thứ 3.',
            'btn1_txt' => 'Học kỳ Doanh nghiệp',
            'btn1_url' => route('partners.index'),
            'btn2_txt' => 'Tin tức hoạt động →',
            'btn2_url' => route('posts.index'),
        ],
        [
            'img'      => asset('storage/tdu-official/thanhdo-img-5.jpg'),
            'fallback' => 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg',
            'kicker'   => 'Sáng tạo Công nghệ Thadoer • Thado Techfest',
            'title'    => 'Nghiên cứu Ứng dụng Trí tuệ Nhân tạo & Đồ án Sinh viên Tiêu biểu',
            'desc'     => 'Khẳng định năng lực qua dự án "Thado AI Smartcheck" (Giải Nhì & AI Media Award) cùng các đề tài NCKH ứng dụng.',
            'btn1_txt' => 'Đồ án Thadoer',
            'btn1_url' => route('projects.index'),
            'btn2_txt' => 'Nghiên cứu khoa học →',
            'btn2_url' => route('research.index'),
        ],
        [
            'img'      => asset('storage/tdu-official/thanhdo-img-6.jpg'),
            'fallback' => 'https://thanhdo.edu.vn/wp-content/uploads/2026/06/thumbnail-home.jpg',
            'kicker'   => 'Hội nhập Quốc tế • Liên kết Đào tạo 2+2 & 1+3',
            'title'    => 'Hợp tác Đào tạo Quốc tế cùng Đại học Tongmyong (Busan, Hàn Quốc)',
            'desc'     => 'Cơ hội chuyển tiếp học tập, thực tập tại doanh nghiệp Hàn Quốc và nhận bằng tốt nghiệp quốc tế dành cho sinh viên CNTT.',
            'btn1_txt' => 'Đối tác Chiến lược',
            'btn1_url' => route('partners.index'),
            'btn2_txt' => 'Liên hệ Khoa CNTT →',
            'btn2_url' => route('contact'),
        ],
    ];
@endphp

<section class="bg-white border-b border-slate-200">
    <div class="container py-5">
        <div x-data="{
                active: 0,
                total: {{ count($heroSlides) }},
                timer: null,
                play() {
                    this.stop();
                    this.timer = setInterval(() => {
                        this.active = (this.active + 1) % this.total;
                    }, 4500);
                },
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                }
             }"
             x-init="play()"
             @mouseenter="stop()"
             @mouseleave="play()"
             class="relative rounded overflow-hidden bg-[#002855] min-h-[320px] sm:min-h-[380px] border border-slate-200 group">

            {{-- Danh sách các Slide --}}
            @foreach($heroSlides as $index => $slide)
            <div x-show="active === {{ $index }}"
                 x-transition:enter="transition-opacity ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-500"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @if($index > 0) style="display: none;" @endif
                 class="absolute inset-0 flex items-end">

                <img src="{{ $slide['img'] }}"
                     onerror="this.onerror=null;this.src='{{ $slide['fallback'] }}';"
                     alt="{{ $slide['title'] }}"
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-50 transition-transform duration-500 ease-out"
                     :class="active === {{ $index }} ? 'scale-105' : 'scale-100'">

                <div class="absolute inset-0 bg-gradient-to-r from-[#001833] via-[#002855]/85 to-transparent"></div>

                <div class="relative z-10 p-6 sm:p-10 lg:px-14 text-white w-full max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#fbbf24] mb-2">
                        {{ $slide['kicker'] }}
                    </p>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-snug mb-3">
                        {{ $slide['title'] }}
                    </h1>
                    <p class="text-slate-200 text-sm sm:text-base mb-6 leading-relaxed max-w-2xl line-clamp-2">
                        {{ $slide['desc'] }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm font-semibold">
                        <a href="{{ $slide['btn1_url'] }}" class="bg-[#f37021] hover:bg-[#d95f16] text-white px-5 py-2.5 rounded transition-colors">
                            {{ $slide['btn1_txt'] }}
                        </a>
                        <a href="{{ $slide['btn2_url'] }}" class="bg-white/15 hover:bg-white/25 text-white border border-white/30 px-5 py-2.5 rounded transition-colors">
                            {{ $slide['btn2_txt'] }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Nút điều hướng Trái / Phải (Hiện rõ khi di chuột vào Banner) --}}
            <button type="button"
                    @click="prev()"
                    aria-label="Slide trước"
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/40 hover:bg-[#f37021] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button type="button"
                    @click="next()"
                    aria-label="Slide tiếp theo"
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/40 hover:bg-[#f37021] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>

            {{-- Chỉ báo Slide (Dots) ở góc dưới bên phải --}}
            <div class="absolute bottom-4 right-6 z-20 flex items-center gap-2">
                @foreach($heroSlides as $index => $slide)
                <button type="button"
                        @click="active = {{ $index }}"
                        aria-label="Chuyển tới slide {{ $index + 1 }}"
                        :class="active === {{ $index }} ? 'w-7 bg-[#f37021]' : 'w-2 bg-white/40 hover:bg-white/75'"
                        class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== 2. TIN TỨC MỚI (8 CỘT) & LỊCH SỰ KIỆN (4 CỘT) – RÚT GỌN TEXT, DỄ ĐỌC ===== --}}
<section class="py-10 bg-white">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- CỘT TRÁI (8 CỘT): TIN TỨC & HOẠT ĐỘNG --}}
            <div class="lg:col-span-8">
                <div class="portal-heading">
                    <h2 class="portal-heading-title">Tin tức &amp; Hoạt động</h2>
                    <a href="{{ route('posts.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                        Xem tất cả →
                    </a>
                </div>

                @if($latestPosts->isNotEmpty())
                @php
                    $firstPost = $latestPosts->first();
                    $otherPosts = $latestPosts->slice(1, 4);
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                    {{-- Bài tiêu điểm lớn (7 cột) --}}
                    <article class="md:col-span-7 flex flex-col">
                        <a href="{{ route('posts.show', $firstPost->slug) }}" class="block aspect-[16/10] bg-slate-100 rounded overflow-hidden mb-3">
                            <img src="{{ $resolveImg($firstPost->thumbnail, 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg') }}"
                                 onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                                 alt="{{ $firstPost->title }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="text-xs text-slate-400 mb-1">
                            @if($firstPost->category)
                            <span class="font-semibold text-[#f37021]">{{ $firstPost->category->name }}</span>
                            <span>•</span>
                            @endif
                            <span>{{ $firstPost->published_at?->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-2 line-clamp-2">
                            <a href="{{ route('posts.show', $firstPost->slug) }}" class="hover:text-[#003876] transition-colors">
                                {{ $firstPost->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-2">
                            {{ $firstPost->excerpt }}
                        </p>
                    </article>

                    {{-- Danh sách 4 bài bên phải (5 cột) – Chỉ hiện Ảnh + Ngày + Tiêu đề 2 dòng gọn gàng --}}
                    <div class="md:col-span-5 divide-y divide-slate-200 border-t md:border-t-0 md:border-l border-slate-200 pt-4 md:pt-0 md:pl-5 flex flex-col justify-between">
                        @foreach($otherPosts as $idx => $post)
                        <article class="py-3 first:pt-0 last:pb-0 flex items-center gap-3.5">
                            <a href="{{ route('posts.show', $post->slug) }}" class="w-20 h-14 rounded overflow-hidden bg-slate-100 shrink-0 block">
                                <img src="{{ $resolveImg($post->thumbnail, $idx % 2 === 0 ? 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg' : 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg') }}"
                                     onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg';"
                                     alt="{{ $post->title }}"
                                     class="w-full h-full object-cover">
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="text-[11px] text-slate-400 mb-0.5">
                                    {{ $post->published_at?->format('d/m/Y') }}
                                </div>
                                <h4 class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug line-clamp-2">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#003876] transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                            </div>
                        </article>
                        @endforeach
                    </div>

                </div>
                @endif
            </div>

            {{-- CỘT PHẢI (4 CỘT): SỰ KIỆN & HỘI THẢO (Cột ngày không bị rớt dòng, địa điểm gọn 1 dòng) --}}
            <div class="lg:col-span-4">
                <div class="portal-heading">
                    <h2 class="portal-heading-title">Sự kiện &amp; Hội thảo</h2>
                    <a href="{{ route('events.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                        Xem lịch →
                    </a>
                </div>

                @if($upcomingEvents->isNotEmpty())
                <div class="divide-y divide-slate-200 border-b border-slate-200">
                    @foreach($upcomingEvents as $event)
                    <article class="py-3.5 first:pt-0 flex items-start gap-3.5 group">
                        <div class="w-14 pr-3 border-r border-slate-200 text-center shrink-0">
                            <div class="text-xl font-extrabold text-[#003876] leading-none group-hover:text-[#f37021] transition-colors">
                                {{ $event->start_datetime?->format('d') ?? '15' }}
                            </div>
                            <div class="text-[11px] font-medium text-slate-400 mt-1 whitespace-nowrap">
                                Thg {{ $event->start_datetime?->format('m') ?? '11' }}
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-slate-900 leading-snug mb-1 line-clamp-2">
                                <a href="{{ route('events.show', $event->slug) }}" class="hover:text-[#003876] transition-colors">
                                    {{ $event->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-400 truncate">
                                @if($event->start_datetime)
                                    <span>{{ $event->start_datetime->format('H:i') }}</span>
                                @endif
                                @if($event->location)
                                    <span> • {{ Str::before($event->location, '(') }}</span>
                                @endif
                            </p>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div class="border border-slate-200 p-6 text-center text-sm text-slate-500">
                    Chưa có lịch sự kiện mới.
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- ===== 3. HAI NGÀNH ĐÀO TẠO MŨI NHỌN (GỌN GÀNG, TRỰC QUAN, KHÔNG NHỒI NHÉT GIÁO TRÌNH) ===== --}}
<section class="py-10 bg-slate-50 border-y border-slate-200">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Hai Định hướng Đào tạo Kỹ sư (Mã ngành 7480201)</h2>
            <a href="{{ route('curriculum') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                Xem khung 150 tín chỉ →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([
                [
                    'code' => 'Data Science & AI',
                    'slug' => 'nganh-khoa-hoc-du-lieu',
                    'img' => 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg',
                    'title' => 'Ngành / Định hướng Khoa học Dữ liệu',
                    'desc' => 'Chuyên sâu về khai phá dữ liệu lớn (Big Data), Học máy (Machine Learning), Học sâu (Deep Learning) và phân tích dữ liệu thông minh phục vụ chuyển đổi số.',
                    'tags' => ['Python & AI', 'Machine Learning', 'Big Data', 'BI Dashboard'],
                ],
                [
                    'code' => 'Information Systems',
                    'slug' => 'nganh-he-thong-thong-tin',
                    'img' => 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg',
                    'title' => 'Ngành / Định hướng Hệ thống Thông tin',
                    'desc' => 'Tập trung phân tích nghiệp vụ (BA), thiết kế kiến trúc, vận hành hệ thống thông tin doanh nghiệp (ERP/CRM/MES), kho dữ liệu và bảo mật hệ thống.',
                    'tags' => ['Business Analysis (BA)', 'Hệ thống ERP/CRM', 'Data Warehouse', 'An toàn thông tin'],
                ],
            ] as $dept)
            <div class="card flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden relative bg-slate-100 border-b border-slate-200">
                        <img src="{{ $dept['img'] }}" alt="{{ $dept['title'] }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-5 text-white font-semibold text-xs tracking-wide">
                            {{ $dept['code'] }}
                        </span>
                    </div>
                    <div class="p-5 sm:p-6">
                        <h3 class="text-lg font-bold text-[#003876] mb-2">
                            <a href="{{ route('curriculum') }}" class="hover:text-[#f37021] transition-colors">
                                {{ $dept['title'] }}
                            </a>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-2 mb-4">{{ $dept['desc'] }}</p>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach($dept['tags'] as $tag)
                            <span class="badge-blue">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Bằng cấp: <strong class="text-slate-700">Kỹ sư CNTT</strong></span>
                    <a href="{{ route('curriculum') }}" class="font-semibold text-[#003876] hover:text-[#f37021]">
                        Chi tiết học phần →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 4. ĐỒ ÁN & SẢN PHẨM SINH VIÊN (GỌN 3 THẺ: ẢNH + TIÊU ĐỀ + CÔNG NGHỆ) ===== --}}
@if($featuredProjects->isNotEmpty())
<section class="py-10 bg-white">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Sản phẩm Sinh viên (Thadoer)</h2>
            <a href="{{ route('projects.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                Xem tất cả đồ án →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
            <article class="card flex flex-col">
                <a href="{{ route('projects.show', $project->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden border-b border-slate-200">
                    <img src="{{ $resolveImg($project->thumbnail, 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg') }}"
                         onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                         alt="{{ $project->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                </a>
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug mb-3 line-clamp-2">
                            <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-[#003876]">
                                {{ $project->title }}
                            </a>
                        </h3>
                    </div>

                    @if($project->technologies)
                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-slate-100">
                        @foreach(array_slice($project->technologies_array, 0, 3) as $tech)
                        <span class="badge-blue">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== 5. NGHIÊN CỨU KHOA HỌC (7 CỘT) & ĐỐI TÁC DOANH NGHIỆP (5 CỘT) ===== --}}
<section class="py-10 bg-slate-50 border-t border-slate-200">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Cột trái (7 cột): Đề tài Nghiên cứu khoa học (Gọn 2 dòng mỗi mục) --}}
            <div class="lg:col-span-7">
                <div class="portal-heading">
                    <h2 class="portal-heading-title">Nghiên cứu Khoa học</h2>
                    <a href="{{ route('research.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                        Xem tất cả →
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded divide-y divide-slate-200">
                    @foreach($featuredResearch as $research)
                    <article class="p-4 hover:bg-slate-50/60 transition-colors flex items-baseline justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-slate-900 leading-snug line-clamp-1">
                                <a href="{{ route('research.show', $research->slug) }}" class="hover:text-[#003876]">
                                    {{ $research->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-400 mt-1 truncate">
                                {{ $research->type === 'paper' ? 'Bài báo khoa học' : 'Đề tài NCKH' }}
                                @if($research->publication)
                                    • {{ $research->publication }}
                                @endif
                            </p>
                        </div>
                        @if($research->year)
                        <span class="text-xs font-bold text-[#003876] shrink-0">{{ $research->year }}</span>
                        @endif
                    </article>
                    @endforeach
                </div>
            </div>

            {{-- Cột phải (5 cột): Mạng lưới Doanh nghiệp Hợp tác --}}
            <div class="lg:col-span-5">
                <div class="portal-heading">
                    <h2 class="portal-heading-title">Đối tác Doanh nghiệp</h2>
                    <a href="{{ route('partners.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#003876]">
                        Học kỳ WILL →
                    </a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-px bg-slate-200 border border-slate-200 rounded overflow-hidden">
                    @foreach($partners as $partner)
                    <a href="{{ route('partners.show', $partner->slug) }}"
                       class="p-3.5 bg-white hover:bg-slate-50 transition-colors flex items-center justify-center h-[72px] text-center">
                        @if($partner->logo)
                            <img src="{{ $resolveImg($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-8 max-w-full object-contain">
                        @else
                            <span class="text-xs font-semibold text-slate-700 hover:text-[#003876] leading-snug">{{ $partner->name }}</span>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
