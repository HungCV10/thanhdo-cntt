@extends('layouts.app')

@section('title', 'Sự kiện & Hội thảo CNTT')
@section('description', 'Danh sách các sự kiện, hội thảo chuyên đề, cuộc thi lập trình và hoạt động sinh viên tại Khoa Công nghệ thông tin – Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Sự kiện & Hội thảo</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Lịch Sự kiện & Hội thảo Chuyên đề</h1>
    </div>
</section>

<section class="py-14 bg-slate-50">
    <div class="container">
        @if($events->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <article class="card flex flex-col">
                <a href="{{ route('events.show', $event->slug) }}" class="block aspect-video bg-blue-50 overflow-hidden relative">
                    @if($event->thumbnail)
                        <img src="{{ \Illuminate\Support\Str::startsWith($event->thumbnail, ['http://', 'https://']) ? $event->thumbnail : asset('storage/'.$event->thumbnail) }}"
                             onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                             alt="{{ $event->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @else
                        <img src="https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg"
                             alt="{{ $event->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                             loading="lazy">
                    @endif
                    <div class="absolute top-3 left-3">
                        @if($event->status === 'upcoming')
                            <span class="badge bg-emerald-500 text-white">Sắp diễn ra</span>
                        @elseif($event->status === 'ongoing')
                            <span class="badge bg-amber-500 text-white">Đang diễn ra</span>
                        @else
                            <span class="badge bg-slate-600 text-white">Đã kết thúc</span>
                        @endif
                    </div>
                </a>

                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-blue-600 font-medium mb-2">
                        @if($event->start_datetime)
                        <span><i class="fa-regular fa-clock mr-1"></i>{{ $event->start_datetime->format('H:i - d/m/Y') }}</span>
                        @endif
                        @if($event->location)
                        <span><i class="fa-solid fa-location-dot mr-1"></i>{{ Str::limit($event->location, 30) }}</span>
                        @endif
                    </div>

                    <h3 class="font-semibold text-slate-900 text-base leading-snug mb-2 line-clamp-2">
                        <a href="{{ route('events.show', $event->slug) }}" class="hover:text-blue-600 transition-colors">
                            {{ $event->title }}
                        </a>
                    </h3>

                    @if($event->description)
                    <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-4">{{ $event->description }}</p>
                    @endif

                    <div class="pt-3 border-t border-slate-100 mt-auto flex items-center justify-between">
                        <a href="{{ route('events.show', $event->slug) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Xem chi tiết <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                        </a>
                        @if($event->registration_url && $event->status === 'upcoming')
                        <a href="{{ $event->registration_url }}" target="_blank" rel="noopener"
                           class="badge badge-amber hover:bg-amber-200 transition-colors">
                            Đăng ký tham gia
                        </a>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $events->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-regular fa-calendar-xmark text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Hiện chưa có sự kiện nào được cập nhật.</p>
        </div>
        @endif

        @if(isset($eventPosts) && $eventPosts->isNotEmpty())
        <div class="mt-14 pt-10 border-t border-slate-200">
            <div class="portal-heading">
                <h2 class="portal-heading-title">Tin tức &amp; Hoạt động Sự kiện Khoa CNTT</h2>
                <a href="{{ route('posts.category', 'tin-tuc-su-kien') }}" class="text-xs font-bold text-[#003876] hover:text-[#f37021] uppercase tracking-wider">
                    Xem tất cả tin tức <i class="fa-solid fa-angles-right ml-1"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($eventPosts as $post)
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
                    </div>
                </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $eventPosts->links() }}
            </div>
        </div>
        @endif
    </div>
</section>

@endsection

