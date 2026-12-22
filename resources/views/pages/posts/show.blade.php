@extends('layouts.app')

@section('title', $post->seo_title ?: $post->title)
@section('description', $post->seo_description ?: ($post->excerpt ?: Str::limit(strip_tags($post->content), 160)))
@if($post->og_image || $post->thumbnail)
@section('og_image', asset('storage/' . ($post->og_image ?: $post->thumbnail)))
@endif

@php
    $isImportedFreeform = str_contains((string) $post->content, 'data-imported-layout="freeform_full"');
    $isImportedAcademic = str_contains((string) $post->content, 'data-imported-layout="academic_box"');
    $containerMaxClass  = ($isImportedFreeform || $isImportedAcademic) ? 'max-w-5xl' : 'max-w-4xl';
@endphp

@section('content')

{{-- ===== HEADER BREADCRUMB ===== --}}
<section class="bg-[#002b5c] text-white py-10 border-b-4 border-[#f37021]">
    <div class="container {{ $containerMaxClass }}">
        <nav class="text-xs text-slate-300 mb-3 flex flex-wrap items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-amber-300 transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('posts.index') }}" class="hover:text-amber-300 transition-colors">Tin tức &amp; Chuyên đề</a>
            @if($post->category)
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="{{ route('posts.category', $post->category->slug) }}" class="text-amber-300 font-semibold hover:underline">{{ $post->category->name }}</a>
            @endif
        </nav>

        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight mb-4 text-white">
            {{ $post->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-5 text-xs sm:text-sm text-slate-200">
            @if($post->author)
            <span><i class="fa-regular fa-user mr-1.5 text-amber-400"></i>{{ $post->author->name }}</span>
            @endif
            @if($post->published_at)
            <span><i class="fa-regular fa-calendar mr-1.5 text-amber-400"></i>{{ $post->published_at->format('d/m/Y H:i') }}</span>
            @endif
            <span><i class="fa-regular fa-eye mr-1.5 text-amber-400"></i>{{ number_format($post->view_count) }} lượt xem</span>
        </div>
    </div>
</section>

{{-- ===== ARTICLE BODY (HỖ TRỢ BỐ CỤC TỰ DO TỪ FILE IMPORT CỦA GIẢNG VIÊN) ===== --}}
<section class="py-10 bg-white">
    <div class="container {{ $containerMaxClass }}">
        {{-- Chỉ hiển thị ảnh đại diện ở đầu nếu bài viết KHÔNG phải bố cục tự do đã nhúng sẵn ảnh bên trong --}}
        @if($post->thumbnail && ! $isImportedFreeform)
        <div class="rounded-lg overflow-hidden mb-8 shadow-sm border border-slate-200">
            <img src="{{ \Illuminate\Support\Str::startsWith($post->thumbnail, ['http://', 'https://']) ? $post->thumbnail : asset('storage/'.$post->thumbnail) }}"
                 onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                 alt="{{ $post->title }}" class="w-full max-h-[480px] object-cover">
        </div>
        @endif

        @if($post->excerpt && ! $isImportedFreeform)
        <div class="p-5 rounded-lg bg-slate-50 border-l-4 border-[#003876] text-slate-700 font-medium text-base leading-relaxed mb-8">
            {{ $post->excerpt }}
        </div>
        @endif

        <style>
            /* Hỗ trợ hiển thị đa dạng bố cục bài viết được Import từ Word (.docx) / HTML của Giảng viên */
            .tdu-imported-article {
                font-size: 1.02rem;
                line-height: 1.8;
                color: #1e293b;
            }
            .tdu-imported-article h2 {
                font-size: 1.5rem;
                font-weight: 800;
                color: #003876;
                margin-top: 1.75rem;
                margin-bottom: 0.75rem;
                padding-bottom: 0.4rem;
                border-bottom: 2px solid #e2e8f0;
            }
            .tdu-imported-article h3 {
                font-size: 1.25rem;
                font-weight: 700;
                color: #002b5c;
                margin-top: 1.4rem;
                margin-bottom: 0.6rem;
            }
            .tdu-imported-article p {
                margin-bottom: 1rem;
            }
            .tdu-imported-article blockquote {
                border-left: 4px solid #f37021;
                background: #fff7ed;
                padding: 1rem 1.25rem;
                border-radius: 0 0.5rem 0.5rem 0;
                font-style: italic;
                margin: 1.25rem 0;
            }
            .tdu-imported-article .tdu-docx-list-item {
                padding-left: 1.25rem;
                margin-bottom: 0.45rem;
            }
            .tdu-imported-article {
                overflow-wrap: anywhere;
            }
            .tdu-imported-article img {
                max-width: 100%;
                height: auto;
            }
            .tdu-imported-article figure {
                margin: 1.5rem 0;
                text-align: center;
            }
            .tdu-imported-article figure img {
                margin-inline: auto;
            }
            .tdu-imported-article figcaption {
                font-size: .875rem;
                color: #475569;
            }
            .tdu-imported-article ul {
                list-style: disc;
                padding-inline-start: 1.5rem;
            }
            .tdu-imported-article ol {
                list-style-type: decimal;
                padding-inline-start: 1.5rem;
            }
            .tdu-imported-article ol[type="a"] { list-style-type: lower-alpha; }
            .tdu-imported-article ol[type="A"] { list-style-type: upper-alpha; }
            .tdu-imported-article ol[type="i"] { list-style-type: lower-roman; }
            .tdu-imported-article ol[type="I"] { list-style-type: upper-roman; }
            .tdu-imported-article div:has(> table) {
                overflow-x: auto;
                max-width: 100%;
            }
            .tdu-imported-article table {
                width: 100%;
                border-collapse: collapse;
            }
            .tdu-imported-article th, .tdu-imported-article td {
                border: 1px solid #cbd5e1;
                padding: .5rem;
                vertical-align: top;
                min-width: 5rem;
            }
            .tdu-imported-article th {
                background: #f1f5f9;
            }
            .tdu-layout-academic {
                background: #f8fafc;
                border: 1px solid #cbd5e1;
                border-top: 4px solid #003876;
                border-radius: 8px;
                padding: 2rem;
            }
        </style>

        {{-- Rich text / Free-form HTML content --}}
        <article class="prose prose-slate max-w-none leading-relaxed text-slate-800">
            {!! $post->content !!}
        </article>

        {{-- Image gallery if any --}}
        @php
            try {
                $postImages = $post->images;
            } catch (\Throwable) {
                $postImages = collect();
            }
        @endphp
        @if($postImages && $postImages->isNotEmpty())
        <div class="mt-10 pt-8 border-t border-slate-200">
            <h3 class="text-lg font-bold text-[#003876] uppercase mb-4">Hình ảnh hoạt động</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($postImages as $img)
                <figure class="rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                    <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $img->caption ?? $post->title }}" class="w-full h-48 object-cover" loading="lazy">
                    @if($img->caption)
                    <figcaption class="p-2.5 text-xs text-slate-600 text-center">{{ $img->caption }}</figcaption>
                    @endif
                </figure>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Share bar --}}
        <div class="mt-10 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('posts.index') }}" class="text-sm font-bold text-[#003876] hover:text-[#f37021] flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách tin tức
            </a>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Chia sẻ:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                   target="_blank" rel="noopener"
                   class="w-8 h-8 rounded bg-[#003876] text-white flex items-center justify-center hover:bg-[#f37021] transition-colors">
                    <i class="fa-brands fa-facebook-f text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== RELATED POSTS ===== --}}
@if($relatedPosts->isNotEmpty())
<section class="py-12 bg-slate-50 border-t border-slate-200">
    <div class="container {{ $containerMaxClass }}">
        <h2 class="text-xl font-bold text-[#003876] uppercase mb-6">Bài viết cùng chuyên mục</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $rel)
            <article class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <a href="{{ route('posts.show', $rel->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden">
                    @if($rel->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($rel->thumbnail, ['http://', 'https://']) ? $rel->thumbnail : asset('storage/'.$rel->thumbnail) }}"
                             onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg';"
                             alt="{{ $rel->title }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <img src="https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg"
                             alt="{{ $rel->title }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </a>
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 text-sm leading-snug mb-2 line-clamp-2">
                        <a href="{{ route('posts.show', $rel->slug) }}" class="hover:text-[#003876] transition-colors">{{ $rel->title }}</a>
                    </h3>
                    <div class="text-xs text-slate-500">
                        <i class="fa-regular fa-calendar mr-1"></i>{{ $rel->published_at?->format('d/m/Y') }}
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
