@extends('layouts.app')

@section('title', $research->title . ' – Nghiên cứu khoa học')
@section('description', $research->description ?: Str::limit(strip_tags($research->content), 160))

@section('content')

<section class="bg-slate-900 text-white py-12">
    <div class="container max-w-4xl">
        <nav class="text-sm text-slate-400 mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('research.index') }}" class="hover:text-white transition-colors">Nghiên cứu khoa học</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-200 line-clamp-1">{{ $research->title }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($research->year)
            <span class="badge bg-blue-600 text-white">Năm {{ $research->year }}</span>
            @endif
            @if($research->type)
            <span class="badge bg-white/15 text-blue-100">{{ $research->type === 'paper' ? 'Bài báo khoa học' : 'Đề tài nghiên cứu' }}</span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight mb-4">
            {{ $research->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-6 text-sm text-slate-300">
            @if($research->authors)
            <span><i class="fa-solid fa-user-pen mr-1.5 text-blue-400"></i>Tác giả: {{ $research->authors }}</span>
            @endif
            @if($research->publication)
            <span><i class="fa-solid fa-book mr-1.5 text-blue-400"></i>Nơi công bố: {{ $research->publication }}</span>
            @endif
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container max-w-4xl">
        @if($research->description)
        <div class="p-6 rounded-2xl bg-blue-50/70 border border-blue-100 text-slate-700 leading-relaxed mb-8">
            <h2 class="font-bold text-slate-900 mb-2">Tóm tắt nghiên cứu</h2>
            <p>{{ $research->description }}</p>
        </div>
        @endif

        @if($research->content)
        <article class="prose prose-slate max-w-none leading-relaxed text-slate-700 space-y-4">
            {!! $research->content !!}
        </article>
        @endif

        @if($research->doi_url)
        <div class="mt-8">
            <a href="{{ $research->doi_url }}" target="_blank" rel="noopener" class="btn-primary text-sm">
                <i class="fa-solid fa-up-right-from-square"></i> Xem đường dẫn công bố / DOI
            </a>
        </div>
        @endif

        <div class="mt-10 pt-6 border-t border-slate-100">
            <a href="{{ route('research.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách nghiên cứu
            </a>
        </div>
    </div>
</section>

@endsection

