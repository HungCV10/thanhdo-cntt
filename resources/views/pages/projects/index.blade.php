@extends('layouts.app')

@section('title', 'Đồ án & Sản phẩm Sinh viên (Thadoer) – Khoa CNTT Đại học Thành Đô')
@section('description', 'Các đồ án tốt nghiệp, sản phẩm công nghệ và hoạt động sáng tạo tiêu biểu do sinh viên Khoa Công nghệ thông tin – Đại học Thành Đô thực hiện.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Đồ án &amp; Hoạt động Sinh viên (Thadoer)</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Đồ án Tốt nghiệp &amp; Sản phẩm Công nghệ Sinh viên (Thadoer)</h1>
    </div>
</section>

{{-- ===== 1. BÀI VIẾT & HOẠT ĐỘNG ĐỒ ÁN SINH VIÊN (THADOER) ===== --}}
@if(isset($projectPosts) && $projectPosts->isNotEmpty())
<section class="py-12 bg-white border-b border-slate-200">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Tin tức &amp; Hoạt động Đồ án Sinh viên (Thadoer)</h2>
            <a href="{{ route('posts.category', 'do-an-sinh-vien-thadoer') }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021] uppercase tracking-wider">
                Xem chuyên mục Sinh viên <i class="fa-solid fa-angles-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projectPosts as $post)
            <article class="card flex flex-col">
                <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden relative">
                    <img src="{{ $post->thumbnail ? (\Illuminate\Support\Str::startsWith($post->thumbnail, ['http://', 'https://']) ? $post->thumbnail : asset('storage/'.$post->thumbnail)) : 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg' }}"
                         onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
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
                            Xem bài viết chi tiết <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $projectPosts->links() }}
        </div>
    </div>
</section>
@endif

{{-- ===== 2. DANH MỤC ĐỒ ÁN & SẢN PHẨM CÔNG NGHỆ TIÊU BIỂU ===== --}}
<section class="py-14 bg-slate-50">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Danh mục Đồ án Tốt nghiệp &amp; Sản phẩm Công nghệ</h2>
        </div>

        @if($projects->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <article class="card flex flex-col">
                <a href="{{ route('projects.show', $project->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden relative">
                    @if($project->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($project->thumbnail, ['http://', 'https://']) ? $project->thumbnail : asset('storage/'.$project->thumbnail) }}"
                             onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @else
                        <img src="https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @endif
                    @if($project->is_featured)
                    <div class="absolute top-3 left-3">
                        <span class="badge bg-amber-400 text-amber-900"><i class="fa-solid fa-star mr-1"></i>Nổi bật</span>
                    </div>
                    @endif
                    @if($project->academic_year)
                    <div class="absolute top-3 right-3">
                        <span class="badge bg-slate-900/75 text-white">{{ $project->academic_year }}</span>
                    </div>
                    @endif
                </a>

                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-bold text-slate-900 text-base leading-snug mb-2 line-clamp-2">
                        <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-blue-600 transition-colors">
                            {{ $project->title }}
                        </a>
                    </h3>

                    @if($project->problem_statement)
                    <p class="text-slate-500 text-sm line-clamp-2 mb-3">{{ $project->problem_statement }}</p>
                    @endif

                    @if($project->technologies)
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @foreach($project->technologies_array as $tech)
                        <span class="badge badge-blue text-xs">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif

                    <div class="mt-auto pt-3 border-t border-slate-100 space-y-1 text-xs text-slate-500">
                        @if($project->team_members)
                        <div><i class="fa-solid fa-users mr-1.5 text-slate-400"></i><strong>Nhóm SV:</strong> {{ $project->team_members }}</div>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $projects->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-solid fa-laptop-code text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Chưa có dự án sinh viên nào được đăng tải.</p>
        </div>
        @endif
    </div>
</section>

@endsection
