@extends('layouts.app')

@section('title', $project->title . ' – Dự án sinh viên CNTT')
@section('description', $project->problem_statement ?: $project->solution ?: $project->title)

@section('content')

<section class="bg-[#003876] text-white py-10 border-b-4 border-[#f37021]">
    <div class="container max-w-4xl">
        <nav class="text-xs text-slate-300 mb-3 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <a href="{{ route('projects.index') }}" class="hover:text-white transition-colors">Đồ án Thadoer</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold line-clamp-1">{{ $project->title }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($project->is_featured)
            <span class="badge bg-amber-400 text-amber-950"><i class="fa-solid fa-star mr-1"></i>Dự án tiêu biểu</span>
            @endif
            @if($project->academic_year)
            <span class="badge bg-[#f37021] text-white">Năm học {{ $project->academic_year }}</span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight mb-4 text-white">
            {{ $project->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-6 text-sm text-slate-200">
            @if($project->team_members)
            <span><i class="fa-solid fa-users mr-1.5 text-amber-400"></i>Nhóm thực hiện: <strong class="text-white">{{ $project->team_members }}</strong></span>
            @endif
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container max-w-4xl">
        @if($project->thumbnail)
        <div class="rounded-2xl overflow-hidden mb-8 shadow-sm border border-slate-100">
            <img src="{{ \Illuminate\Support\Str::startsWith($project->thumbnail, ['http://', 'https://']) ? $project->thumbnail : asset('storage/'.$project->thumbnail) }}"
                 onerror="this.onerror=null;this.src='https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';"
                 alt="{{ $project->title }}" class="w-full max-h-[460px] object-cover">
        </div>
        @endif

        {{-- Action Links --}}
        @if($project->demo_url || $project->github_url || $project->video_url)
        <div class="flex flex-wrap gap-3 mb-8">
            @if($project->demo_url)
            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="btn-primary text-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem bản Demo
            </a>
            @endif
            @if($project->github_url)
            <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="btn-outline text-sm">
                <i class="fa-brands fa-github"></i> Mã nguồn GitHub
            </a>
            @endif
            @if($project->video_url)
            <a href="{{ $project->video_url }}" target="_blank" rel="noopener" class="btn-outline text-sm">
                <i class="fa-brands fa-youtube text-red-600"></i> Video giới thiệu
            </a>
            @endif
        </div>
        @endif

        <div class="space-y-8">
            @if($project->problem_statement)
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <h2 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-amber-500"></i> Bài toán đặt ra
                </h2>
                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $project->problem_statement }}</p>
            </div>
            @endif

            @if($project->solution)
            <div class="p-6 rounded-2xl bg-blue-50/50 border border-blue-100">
                <h2 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb text-blue-600"></i> Giải pháp & Kết quả đạt được
                </h2>
                <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $project->solution }}</p>
            </div>
            @endif

            @if($project->technologies)
            <div>
                <h2 class="text-lg font-bold text-slate-900 mb-3">Công nghệ sử dụng</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($project->technologies_array as $tech)
                    <span class="px-3.5 py-1.5 rounded-xl bg-blue-100 text-blue-800 font-semibold text-sm">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="mt-10 pt-6 border-t border-slate-100">
            <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách dự án
            </a>
        </div>
    </div>
</section>

@endsection

