@extends('layouts.app')

@section('title', $lecturer->display_title . ' – Đội ngũ giảng viên CNTT')
@section('description', $lecturer->biography ? Str::limit(strip_tags($lecturer->biography), 160) : 'Thông tin giảng viên ' . $lecturer->display_title . ' tại Khoa CNTT – Đại học Thành Đô.')

@section('content')

<section class="bg-slate-900 text-white py-12">
    <div class="container max-w-5xl">
        <nav class="text-sm text-slate-400 mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('lecturers.index') }}" class="hover:text-white transition-colors">Đội ngũ giảng viên</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-white">{{ $lecturer->display_title }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <div class="w-32 h-32 rounded-full overflow-hidden ring-4 ring-blue-500/40 shrink-0 bg-blue-100">
                @if($lecturer->avatar)
                    <img src="{{ asset('storage/'.$lecturer->avatar) }}" alt="{{ $lecturer->full_name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center">
                        <i class="fa-regular fa-user text-white text-4xl"></i>
                    </div>
                @endif
            </div>

            <div class="text-center sm:text-left">
                @if($lecturer->position)
                <span class="badge bg-blue-600 text-white mb-2">{{ $lecturer->position }}</span>
                @endif
                <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $lecturer->display_title }}</h1>
                @if($lecturer->specialization)
                <p class="text-blue-200 mt-1 text-sm sm:text-base">
                    <i class="fa-solid fa-laptop-code mr-1.5"></i>Chuyên môn: {{ $lecturer->specialization }}
                </p>
                @endif
                @if($lecturer->email)
                <p class="text-slate-300 mt-2 text-sm">
                    <i class="fa-regular fa-envelope mr-1.5 text-blue-400"></i>
                    <a href="mailto:{{ $lecturer->email }}" class="hover:underline">{{ $lecturer->email }}</a>
                </p>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="container max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Bio & Details --}}
            <div class="lg:col-span-2 space-y-8">
                @if($lecturer->biography)
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-user-graduate text-blue-600"></i> Tiểu sử học thuật
                    </h2>
                    <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $lecturer->biography }}</div>
                </div>
                @endif

                @if($lecturer->education)
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-blue-600"></i> Quá trình đào tạo
                    </h2>
                    <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $lecturer->education }}</div>
                </div>
                @endif

                @if($lecturer->publications)
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-book-open text-blue-600"></i> Công trình nghiên cứu & Bài báo
                    </h2>
                    <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $lecturer->publications }}</div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                    <h3 class="font-bold text-slate-900 mb-3">Lĩnh vực nghiên cứu</h3>
                    @if($lecturer->research_areas)
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_map('trim', explode(',', $lecturer->research_areas)) as $area)
                                <span class="badge badge-blue">{{ $area }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Đang cập nhật.</p>
                    @endif
                </div>

                @if($projects->isNotEmpty())
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                    <h3 class="font-bold text-slate-900 mb-4">Dự án sinh viên hướng dẫn</h3>
                    <ul class="space-y-3">
                        @foreach($projects as $proj)
                        <li>
                            <a href="{{ route('projects.show', $proj->slug) }}" class="block p-3 rounded-xl bg-white border border-slate-100 hover:border-blue-300 transition-colors">
                                <div class="font-semibold text-sm text-slate-800 line-clamp-2">{{ $proj->title }}</div>
                                @if($proj->academic_year)
                                <div class="text-xs text-slate-400 mt-1">Năm học: {{ $proj->academic_year }}</div>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-100">
            <a href="{{ route('lecturers.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách giảng viên
            </a>
        </div>
    </div>
</section>

@endsection

