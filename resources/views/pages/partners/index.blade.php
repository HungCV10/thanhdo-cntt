@extends('layouts.app')

@section('title', 'Học kỳ Doanh nghiệp (WILL) & Đối tác Chiến lược – Khoa CNTT Đại học Thành Đô')
@section('description', 'Hoạt động Học kỳ Doanh nghiệp (20 tín chỉ theo mô hình WILL), mạng lưới doanh nghiệp đối tác chiến lược và cơ hội việc làm dành cho sinh viên Khoa CNTT – Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Học kỳ Doanh nghiệp (WILL) &amp; Hợp tác</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Học kỳ Doanh nghiệp (WILL) &amp; Mạng lưới Đối tác Chiến lược</h1>
        <p class="text-slate-200 text-sm mt-1 max-w-3xl">
            Chương trình thực tập hưởng lương 20 tín chỉ (3–6 tháng) theo mô hình WILL và hợp tác doanh nghiệp trong nước – quốc tế tại Khoa CNTT – Trường Đại học Thành Đô.
        </p>
    </div>
</section>

{{-- ===== 1. BÀI VIẾT & HOẠT ĐỘNG HỌC KỲ DOANH NGHIỆP (WILL) ===== --}}
@if(isset($willPosts) && $willPosts->isNotEmpty())
<section class="py-12 bg-white border-b border-slate-200">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Tin tức &amp; Hoạt động Học kỳ Doanh nghiệp (WILL)</h2>
            <a href="{{ route('posts.category', 'hoc-ky-doanh-nghiep-will') }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021] uppercase tracking-wider">
                Xem chuyên mục WILL <i class="fa-solid fa-angles-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($willPosts as $post)
            <article class="card flex flex-col">
                <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden relative">
                    <img src="{{ $post->thumbnail ? (\Illuminate\Support\Str::startsWith($post->thumbnail, ['http://', 'https://']) ? $post->thumbnail : asset('storage/'.$post->thumbnail)) : 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg' }}"
                         onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg';"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                         loading="lazy">
                    @if($post->category)
                    <span class="absolute top-3 left-3 badge bg-[#f37021] text-white shadow-sm">{{ $post->category->name }}</span>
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
                            Xem chi tiết hoạt động <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $willPosts->links() }}
        </div>
    </div>
</section>
@endif

{{-- ===== 2. DANH SÁCH DOANH NGHIỆP ĐỐI TÁC CHIẾN LƯỢC ===== --}}
<section class="py-14 bg-slate-50">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Mạng lưới Doanh nghiệp &amp; Đại học Đối tác Chiến lược</h2>
        </div>

        @if($partners->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partners as $partner)
            <article class="card p-6 flex flex-col">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center p-2 shrink-0">
                        @if($partner->logo)
                            <img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" class="max-h-12 max-w-full object-contain" loading="lazy">
                        @else
                            <i class="fa-solid fa-building text-[#003876] text-2xl"></i>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg leading-tight">
                            <a href="{{ route('partners.show', $partner->slug) }}" class="hover:text-[#f37021] transition-colors">
                                {{ $partner->name }}
                            </a>
                        </h3>
                        @if($partner->is_featured)
                        <span class="badge badge-blue text-xs mt-1">Đối tác chiến lược</span>
                        @endif
                    </div>
                </div>

                @if($partner->description)
                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3 mb-4">{{ $partner->description }}</p>
                @endif

                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="{{ route('partners.show', $partner->slug) }}" class="font-semibold text-[#003876] hover:text-[#f37021]">
                        Thông tin hợp tác &amp; Thực tập <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                    @if($partner->website_url)
                    <a href="{{ $partner->website_url }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-globe"></i> Website
                    </a>
                    @endif
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $partners->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-solid fa-building text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Chưa có danh sách doanh nghiệp đối tác.</p>
        </div>
        @endif
    </div>
</section>

@endsection
