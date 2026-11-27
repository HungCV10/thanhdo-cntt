@extends('layouts.app')

@section('title', 'Chương trình đào tạo Kỹ sư CNTT (Mã ngành 7480201) – Đại học Thành Đô')
@section('description', 'Khung chương trình đào tạo Kỹ sư Công nghệ thông tin 150 tín chỉ (Mã ngành 7480201) tại Trường Đại học Thành Đô: Khoa học Dữ liệu và Hệ thống Thông tin.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Chương trình Đào tạo (Mã ngành 7480201)</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">
            Chương trình Đào tạo Kỹ sư: Khoa học Dữ liệu &amp; Hệ thống Thông tin
        </h1>
        <p class="text-slate-200 text-sm mt-1 max-w-3xl">
            Mã ngành: 7480201 • Khối lượng toàn khóa: 150 tín chỉ (bao gồm Học kỳ Doanh nghiệp 20 tín chỉ theo mô hình WILL) • Danh hiệu cấp bằng: Kỹ sư.
        </p>
    </div>
</section>

{{-- ===== 1. THÔNG TIN TỔNG QUAN CHƯƠNG TRÌNH CHUẨN THANHDO.EDU.VN ===== --}}
<section class="bg-slate-50 border-b border-slate-200">
    <div class="container">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 border-x border-slate-200 bg-white">
            @foreach([
                ['label' => 'Mã ngành đào tạo',    'value' => '7480201 (Kỹ sư CNTT)'],
                ['label' => 'Tổng khối lượng',     'value' => '150 Tín chỉ (4 năm)'],
                ['label' => 'Học kỳ Doanh nghiệp', 'value' => '20 Tín chỉ (3–6 tháng)'],
                ['label' => 'Liên kết Quốc tế',    'value' => '2+2 ĐH Tongmyong (HQ)'],
            ] as $info)
            <div class="p-5">
                <div class="text-xs text-slate-500">{{ $info['label'] }}</div>
                <div class="font-bold text-[#003876] text-sm sm:text-base mt-1">{{ $info['value'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 2. CẤU TRÚC KHỐI KIẾN THỨC 150 TÍN CHỈ ===== --}}
<section class="py-10">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Cấu trúc Khung Chương trình 150 Tín chỉ (Mô hình WILL)</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                [
                    'step' => 'Khối 01',
                    'title' => 'Kiến thức Giáo dục Đại cương',
                    'desc' => 'Toán cao cấp, Đại số tuyến tính, Xác suất thống kê, Tiếng Anh công nghệ thông tin và kỹ năng mềm.',
                ],
                [
                    'step' => 'Khối 02',
                    'title' => 'Kiến thức Cơ sở Ngành CNTT',
                    'desc' => 'Lập trình căn bản, Lập trình hướng đối tượng, Cấu trúc dữ liệu & Giải thuật, Cơ sở dữ liệu, Mạng máy tính và Hệ điều hành.',
                ],
                [
                    'step' => 'Khối 03',
                    'title' => 'Định hướng KHDL & Hệ thống Thông tin',
                    'desc' => 'Chuyên sâu vào Khoa học Dữ liệu & AI (Big Data, Machine Learning, Deep Learning) hoặc Hệ thống Thông tin (Phân tích thiết kế HTTT, ERP, BA).',
                ],
                [
                    'step' => 'Khối 04',
                    'title' => 'Học kỳ Doanh nghiệp (20 TC) & Đồ án TN',
                    'desc' => 'Thực tập thực tế hưởng lương 3–6 tháng tại doanh nghiệp đối tác (Samsung, LG Display, FPT, Viettel...) và bảo vệ Đồ án tốt nghiệp Kỹ sư.',
                ],
            ] as $block)
            <div class="card p-5 border-t-4 border-t-[#003876]">
                <span class="badge-blue mb-2.5">{{ $block['step'] }}</span>
                <h3 class="text-base font-extrabold text-[#003876] mb-2">{{ $block['title'] }}</h3>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $block['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 3. CHI TIẾT 02 NGÀNH / ĐỊNH HƯỚNG: KHOA HỌC DỮ LIỆU & HỆ THỐNG THÔNG TIN ===== --}}
<section class="py-10 bg-white border-y border-slate-200" x-data="{ tab: 'khdl' }">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Chi tiết 02 Định hướng Đào tạo &amp; Học phần Chuyên sâu</h2>
        </div>

        {{-- Nút chuyển Tab 2 ngành --}}
        <div class="flex flex-wrap gap-3 mb-8">
            <button @click="tab = 'khdl'"
                    :class="tab === 'khdl' ? 'bg-[#003876] text-white border-[#003876]' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                    class="px-5 py-2.5 rounded border font-semibold text-sm transition-colors">
                1. Khoa học Dữ liệu &amp; Trí tuệ Nhân tạo (Data Science)
            </button>
            <button @click="tab = 'httt'"
                    :class="tab === 'httt' ? 'bg-[#003876] text-white border-[#003876]' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                    class="px-5 py-2.5 rounded border font-semibold text-sm transition-colors">
                2. Hệ thống Thông tin (Information Systems)
            </button>
        </div>

        {{-- TAB 1: KHOA HỌC DỮ LIỆU --}}
        <div x-show="tab === 'khdl'" class="space-y-6">
            <div class="p-5 bg-slate-50 border-l-4 border-[#003876]">
                <h3 class="text-base sm:text-lg font-bold text-[#003876] mb-1.5">Định hướng Khoa học Dữ liệu &amp; Trí tuệ Nhân tạo</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Trang bị kiến thức chuyên sâu về xử lý dữ liệu lớn (Big Data), học máy (Machine Learning), học sâu (Deep Learning), thị giác máy tính và khai thác giá trị từ dữ liệu phục vụ quản trị thông minh (tiêu biểu như hệ sinh thái dự án <em>Thado AI Smartcheck</em> tại Phòng Samsung – Thành Đô Lab).
                </p>
            </div>

            <div class="border border-slate-200 divide-y divide-slate-200 bg-white">
                @foreach([
                    ['name' => 'Lập trình Python cho Khoa học dữ liệu & AI', 'credits' => '3 tín chỉ'],
                    ['name' => 'Xác suất thống kê ứng dụng & Phân tích dữ liệu', 'credits' => '3 tín chỉ'],
                    ['name' => 'Khai phá dữ liệu (Data Mining)', 'credits' => '3 tín chỉ'],
                    ['name' => 'Học máy (Machine Learning)', 'credits' => '4 tín chỉ'],
                    ['name' => 'Học sâu & Mạng nơ-ron (Deep Learning)', 'credits' => '4 tín chỉ'],
                    ['name' => 'Xử lý Dữ liệu lớn (Big Data: Spark, Hadoop, Kafka)', 'credits' => '3 tín chỉ'],
                    ['name' => 'Trực quan hóa dữ liệu & Phân tích kinh doanh (BI)', 'credits' => '3 tín chỉ'],
                    ['name' => 'Học kỳ Doanh nghiệp Chuyên ngành Khoa học Dữ liệu', 'credits' => '20 tín chỉ'],
                ] as $idx => $course)
                <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold text-slate-400 w-5">{{ sprintf('%02d', $idx + 1) }}</span>
                        <span class="font-medium text-slate-800">{{ $course['name'] }}</span>
                    </div>
                    <span class="text-xs font-semibold text-[#003876] shrink-0 ml-4">{{ $course['credits'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 2: HỆ THỐNG THÔNG TIN --}}
        <div x-show="tab === 'httt'" style="display: none" class="space-y-6">
            <div class="p-5 bg-slate-50 border-l-4 border-[#003876]">
                <h3 class="text-base sm:text-lg font-bold text-[#003876] mb-1.5">Định hướng Hệ thống Thông tin (Information Systems)</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Tập trung vào việc phân tích nghiệp vụ (Business Analysis), thiết kế, vận hành và quản lý các hệ thống thông tin trong doanh nghiệp, nhà máy thông minh và cơ quan nhà nước (ERP, CRM, MES, Kho dữ liệu và An toàn bảo mật hệ thống).
                </p>
            </div>

            <div class="border border-slate-200 divide-y divide-slate-200 bg-white">
                @foreach([
                    ['name' => 'Phân tích và Thiết kế Hệ thống thông tin', 'credits' => '4 tín chỉ'],
                    ['name' => 'Hệ quản trị Cơ sở dữ liệu nâng cao (PostgreSQL / Oracle)', 'credits' => '3 tín chỉ'],
                    ['name' => 'Phân tích nghiệp vụ phần mềm (Business Analysis - BA)', 'credits' => '3 tín chỉ'],
                    ['name' => 'Hệ thống Hoạch định Nguồn lực Doanh nghiệp (ERP/MES)', 'credits' => '4 tín chỉ'],
                    ['name' => 'Phát triển Ứng dụng Web & Hệ thống Doanh nghiệp', 'credits' => '4 tín chỉ'],
                    ['name' => 'Kho dữ liệu & Hệ hỗ trợ ra quyết định (Data Warehouse)', 'credits' => '3 tín chỉ'],
                    ['name' => 'An toàn và Bảo mật Hệ thống thông tin', 'credits' => '3 tín chỉ'],
                    ['name' => 'Học kỳ Doanh nghiệp Chuyên ngành Hệ thống Thông tin', 'credits' => '20 tín chỉ'],
                ] as $idx => $course)
                <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold text-slate-400 w-5">{{ sprintf('%02d', $idx + 1) }}</span>
                        <span class="font-medium text-slate-800">{{ $course['name'] }}</span>
                    </div>
                    <span class="text-xs font-semibold text-[#003876] shrink-0 ml-4">{{ $course['credits'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== 4. CHUYÊN ĐỀ HỌC THUẬT & BÀI VIẾT 02 NGÀNH (KHOA HỌC DỮ LIỆU & HỆ THỐNG THÔNG TIN) ===== --}}
@if(isset($curriculumPosts) && $curriculumPosts->isNotEmpty())
<section class="py-12 bg-slate-50">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Chuyên đề Học thuật &amp; Bài viết Ngành Khoa học Dữ liệu – Hệ thống Thông tin</h2>
            <a href="{{ route('posts.index') }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021] uppercase tracking-wider">
                Xem tất cả bài viết <i class="fa-solid fa-angles-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($curriculumPosts as $post)
            <article class="card flex flex-col">
                <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden relative">
                    <img src="{{ $post->thumbnail ? (\Illuminate\Support\Str::startsWith($post->thumbnail, ['http://', 'https://']) ? $post->thumbnail : asset('storage/'.$post->thumbnail)) : 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg' }}"
                         onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                         loading="lazy">
                    @if($post->category)
                    <span class="absolute top-3 left-3 badge bg-[#003876] text-white shadow-sm">{{ $post->category->name }}</span>
                    @endif
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="text-xs text-slate-400 mb-2">
                        <i class="fa-regular fa-calendar mr-1"></i>{{ $post->published_at?->format('d/m/Y') }}
                    </div>
                    <h3 class="font-bold text-slate-900 text-base leading-snug mb-2 line-clamp-2">
                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#f37021] transition-colors">
                            {{ $post->title }}
                        </a>
                    </h3>
                    @if($post->excerpt)
                    <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $post->excerpt }}</p>
                    @endif
                    <div class="mt-auto pt-3 border-t border-slate-100">
                        <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021]">
                            Đọc chi tiết chuyên đề <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $curriculumPosts->links() }}
        </div>
    </div>
</section>
@endif

@endsection
