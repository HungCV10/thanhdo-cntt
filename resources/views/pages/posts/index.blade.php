@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' – Tin tức & Sự kiện' : 'Tin tức & Sự kiện')
@section('description', isset($category) ? ($category->description ?? 'Danh sách bài viết thuộc chuyên mục ' . $category->name) : 'Cập nhật tin tức học thuật, sự kiện, hội thảo và thông báo tuyển sinh mới nhất từ Khoa CNTT – Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            @if(isset($category))
                <a href="{{ route('posts.index') }}" class="hover:text-white transition-colors">Tin tức & Thông báo</a>
                <i class="fa-solid fa-angle-right text-[10px]"></i>
                <span class="text-amber-400 font-bold">{{ $category->name }}</span>
            @else
                <span class="text-amber-400 font-bold">Tin tức – Sự kiện – Thông báo</span>
            @endif
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">
            {{ isset($category) ? $category->name : 'Tin tức – Sự kiện & Thông báo Học vụ' }}
        </h1>
    </div>
</section>

<section class="py-14 bg-slate-50">
    <div class="container">

        {{-- ===== CATEGORY FILTER BAR ===== --}}
        @if($categories->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 mb-10">
            <a href="{{ route('posts.index') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !isset($category) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                Tất cả bài viết
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('posts.category', $cat->slug) }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ (isset($category) && $category->id === $cat->id) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                {{ $cat->name }}
                <span class="ml-1 text-xs opacity-75">({{ $cat->posts_count }})</span>
            </a>
            @endforeach
            <a href="{{ route('events.index') }}"
               class="ml-auto px-4 py-2 rounded-full text-sm font-semibold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-all">
                <i class="fa-regular fa-calendar-check mr-1"></i> Sự kiện sắp tới
            </a>
        </div>
        @endif

        {{-- ===== THÔNG BÁO KẾT QUẢ TÌM KIẾM ===== --}}
        @if(request('q'))
        <div class="mb-8 p-4 rounded-xl bg-white border border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass text-[#003876] mr-1.5"></i>
                Kết quả tìm kiếm cho từ khóa: <strong class="text-[#003876]">"{{ request('q') }}"</strong>
                <span class="text-slate-500 ml-1">({{ $posts->total() }} bài viết)</span>
            </div>
            <a href="{{ route('posts.index') }}" class="text-xs font-bold text-[#f37021] hover:underline">
                <i class="fa-solid fa-xmark mr-1"></i> Xóa bộ lọc tìm kiếm
            </a>
        </div>
        @endif

        {{-- ===== FEATURED POST ===== --}}
        @if(isset($featuredPost) && $featuredPost && !isset($category) && !request('q') && $posts->currentPage() === 1)
        <div class="mb-12">
            <article class="card grid grid-cols-1 lg:grid-cols-12 overflow-hidden">
                <a href="{{ route('posts.show', $featuredPost->slug) }}" class="lg:col-span-7 block aspect-video lg:aspect-auto bg-blue-100 overflow-hidden">
                    @if($featuredPost->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($featuredPost->thumbnail, ['http://', 'https://']) ? $featuredPost->thumbnail : asset('storage/'.$featuredPost->thumbnail) }}"
                             onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                             alt="{{ $featuredPost->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    @else
                        <img src="https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg"
                             alt="{{ $featuredPost->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    @endif
                </a>
                <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-center">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="badge bg-amber-100 text-amber-800"><i class="fa-solid fa-bolt mr-1"></i>Tiêu điểm</span>
                        @if($featuredPost->category)
                        <span class="badge badge-blue">{{ $featuredPost->category->name }}</span>
                        @endif
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-3 leading-snug">
                        <a href="{{ route('posts.show', $featuredPost->slug) }}" class="hover:text-blue-600 transition-colors">
                            {{ $featuredPost->title }}
                        </a>
                    </h2>
                    @if($featuredPost->excerpt)
                    <p class="text-slate-600 text-sm leading-relaxed mb-5 line-clamp-3">{{ $featuredPost->excerpt }}</p>
                    @endif
                    <div class="flex items-center justify-between text-xs text-slate-400 pt-4 border-t border-slate-100 mt-auto">
                        <span><i class="fa-regular fa-calendar mr-1"></i>{{ $featuredPost->published_at?->format('d/m/Y') }}</span>
                        <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($featuredPost->view_count) }} lượt xem</span>
                    </div>
                </div>
            </article>
        </div>
        @endif

        {{-- ===== POSTS GRID ===== --}}
        @if($posts->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <article class="card flex flex-col">
                <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-video bg-blue-50 overflow-hidden">
                    @if($post->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($post->thumbnail, ['http://', 'https://']) ? $post->thumbnail : asset('storage/'.$post->thumbnail) }}"
                             onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg';"
                             alt="{{ $post->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @else
                        <img src="https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg"
                             alt="{{ $post->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @endif
                </a>

                <div class="p-5 flex-1 flex flex-col">
                    @if($post->category)
                    <div class="mb-2">
                        <a href="{{ route('posts.category', $post->category->slug) }}" class="badge badge-blue text-xs hover:bg-blue-200 transition-colors">
                            {{ $post->category->name }}
                        </a>
                    </div>
                    @endif

                    <h3 class="font-semibold text-slate-900 text-base leading-snug mb-2 line-clamp-2">
                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-blue-600 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h3>

                    @if($post->excerpt)
                    <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-4">{{ $post->excerpt }}</p>
                    @endif

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs text-slate-400 mt-auto">
                        <span><i class="fa-regular fa-calendar mr-1"></i>{{ $post->published_at?->format('d/m/Y') }}</span>
                        <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($post->view_count) }} lượt xem</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-regular fa-folder-open text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Chưa có bài viết nào trong chuyên mục này.</p>
        </div>
        @endif

    </div>
</section>

@endsection

