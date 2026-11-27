@extends('layouts.app')

@section('title', $event->title . ' – Sự kiện CNTT')
@section('description', $event->description ?: Str::limit(strip_tags($event->content), 160))

@section('content')

<section class="bg-slate-900 text-white py-12">
    <div class="container max-w-4xl">
        <nav class="text-sm text-slate-400 mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('events.index') }}" class="hover:text-white transition-colors">Sự kiện</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-200 line-clamp-1">{{ $event->title }}</span>
        </nav>

        <div class="mb-3">
            @if($event->status === 'upcoming')
                <span class="badge bg-emerald-500 text-white">Sắp diễn ra</span>
            @elseif($event->status === 'ongoing')
                <span class="badge bg-amber-500 text-white">Đang diễn ra</span>
            @else
                <span class="badge bg-slate-600 text-white">Đã kết thúc</span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight mb-4">
            {{ $event->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-6 text-sm text-slate-300">
            @if($event->start_datetime)
            <span>
                <i class="fa-regular fa-calendar-check mr-1.5 text-blue-400"></i>
                Bắt đầu: {{ $event->start_datetime->format('H:i - d/m/Y') }}
            </span>
            @endif
            @if($event->end_datetime)
            <span>
                <i class="fa-regular fa-clock mr-1.5 text-blue-400"></i>
                Kết thúc: {{ $event->end_datetime->format('H:i - d/m/Y') }}
            </span>
            @endif
            @if($event->location)
            <span>
                <i class="fa-solid fa-location-dot mr-1.5 text-blue-400"></i>
                {{ $event->location }}
            </span>
            @endif
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container max-w-4xl">
        @if($event->thumbnail)
        <div class="rounded-2xl overflow-hidden mb-8 shadow-sm border border-slate-100">
            <img src="{{ \Illuminate\Support\Str::startsWith($event->thumbnail, ['http://', 'https://']) ? $event->thumbnail : asset('storage/'.$event->thumbnail) }}"
                 onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                 alt="{{ $event->title }}" class="w-full max-h-[460px] object-cover">
        </div>
        @endif

        @if($event->description)
        <div class="p-5 rounded-xl bg-blue-50/70 border-l-4 border-blue-600 text-slate-700 font-medium mb-8">
            {{ $event->description }}
        </div>
        @endif

        <article class="prose prose-slate max-w-none leading-relaxed text-slate-700 space-y-4">
            {!! $event->content !!}
        </article>

        @if($event->registration_url && $event->status === 'upcoming')
        <div class="mt-8 p-6 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-lg">Đăng ký tham dự sự kiện</h3>
                <p class="text-sm text-blue-100">Số lượng chỗ ngồi có hạn, hãy đăng ký sớm để giữ chỗ.</p>
            </div>
            <a href="{{ $event->registration_url }}" target="_blank" rel="noopener" class="btn-white shrink-0">
                <i class="fa-solid fa-pen-to-square"></i> Đăng ký ngay
            </a>
        </div>
        @endif

        <div class="mt-10 pt-6 border-t border-slate-100">
            <a href="{{ route('events.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách sự kiện
            </a>
        </div>
    </div>
</section>

@endsection

