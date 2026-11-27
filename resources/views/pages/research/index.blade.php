@extends('layouts.app')

@section('title', 'Nghiên cứu Khoa học & Công nghệ – Khoa CNTT Đại học Thành Đô')
@section('description', 'Các đề tài nghiên cứu khoa học, công bố bài báo và chuyên đề đổi mới sáng tạo của giảng viên, sinh viên Khoa CNTT – Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Nghiên cứu khoa học</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Hoạt động Nghiên cứu Khoa học &amp; Công bố Học thuật</h1>
    </div>
</section>

{{-- ===== 1. BÀI VIẾT & TIN TỨC NGHIÊN CỨU KHOA HỌC ===== --}}
@if(isset($researchPosts) && $researchPosts->isNotEmpty())
<section class="py-12 bg-white border-b border-slate-200">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Tin tức &amp; Chuyên đề Nghiên cứu Khoa học</h2>
            <a href="{{ route('posts.category', 'nghien-cuu-khoa-hoc') }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021] uppercase tracking-wider">
                Xem chuyên mục NCKH <i class="fa-solid fa-angles-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($researchPosts as $post)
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
                            Xem bài viết nghiên cứu <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $researchPosts->links() }}
        </div>
    </div>
</section>
@endif

{{-- ===== 2. DANH MỤC ĐỀ TÀI NCKH & BÀI BÁO KHOA HỌC ===== --}}
<section class="py-14 bg-slate-50">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Danh mục Đề tài NCKH &amp; Công bố Khoa học</h2>
        </div>

        <div class="flex flex-wrap items-center gap-2 max-w-4xl mx-auto mb-8">
            <a href="{{ route('research.index') }}"
               class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ !request('type') ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                Tất cả công trình
            </a>
            <a href="{{ route('research.index', ['type' => 'project']) }}"
               class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ in_array(request('type'), ['project', 'research'], true) ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                Đề tài nghiên cứu
            </a>
            <a href="{{ route('research.index', ['type' => 'paper']) }}"
               class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ request('type') === 'paper' ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                Bài báo khoa học
            </a>
        </div>

        @if($researches->isNotEmpty())
        <div class="max-w-4xl mx-auto bg-white border border-slate-200 divide-y divide-slate-200">
            @foreach($researches as $item)
            <article class="p-6 hover:bg-slate-50/70 transition-colors">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-2">
                    @if($item->year)
                    <span class="font-bold text-[#003876]">{{ $item->year }}</span>
                    <span>•</span>
                    @endif
                    @if($item->type)
                    <span class="font-medium text-slate-700">
                        {{ $item->type === 'paper' ? 'Bài báo khoa học' : 'Đề tài nghiên cứu' }}
                    </span>
                    @endif
                    @if($item->is_featured)
                    <span>•</span>
                    <span class="text-[#f37021] font-semibold">Công trình tiêu biểu</span>
                    @endif
                </div>

                <h3 class="text-lg font-bold text-slate-900 mb-2 leading-snug">
                    <a href="{{ route('research.show', $item->slug) }}" class="hover:text-[#003876] transition-colors">
                        {{ $item->title }}
                    </a>
                </h3>

                @if($item->description)
                <p class="text-sm text-slate-600 leading-relaxed mb-3">{{ $item->description }}</p>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                    <div class="flex flex-wrap items-center gap-4">
                        @if($item->authors)
                        <span><strong>Tác giả:</strong> {{ $item->authors }}</span>
                        @endif
                        @if($item->publication)
                        <span>• {{ $item->publication }}</span>
                        @endif
                    </div>
                    <a href="{{ route('research.show', $item->slug) }}" class="text-[#003876] font-semibold hover:underline">
                        Xem chi tiết →
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10 max-w-4xl mx-auto">
            {{ $researches->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-solid fa-flask text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Chưa có công trình nghiên cứu nào được cập nhật.</p>
        </div>
        @endif
    </div>
</section>

@endsection
