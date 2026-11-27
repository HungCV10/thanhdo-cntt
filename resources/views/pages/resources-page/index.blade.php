@extends('layouts.app')

@section('title', 'Thư viện tài nguyên học tập CNTT')
@section('description', 'Kho tài liệu học tập, giáo trình, bài giảng, mã nguồn mẫu và video hướng dẫn dành cho sinh viên ngành Công nghệ thông tin – Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Học liệu & Biểu mẫu</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Thư viện Học liệu, Quy chế & Biểu mẫu Sinh viên</h1>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="container">
        {{-- Thanh lọc & Tìm kiếm Học liệu --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('resources.index') }}"
                   class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ !request('type') ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                    Tất cả học liệu
                </a>
                <a href="{{ route('resources.index', ['type' => 'document']) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ request('type') === 'document' ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                    <i class="fa-solid fa-file-pdf mr-1"></i> Đề cương &amp; Tài liệu
                </a>
                <a href="{{ route('resources.index', ['type' => 'video']) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ request('type') === 'video' ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                    <i class="fa-solid fa-circle-play mr-1"></i> Video bài giảng
                </a>
                <a href="{{ route('resources.index', ['type' => 'link']) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide transition-all {{ request('type') === 'link' ? 'bg-[#003876] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200' }}">
                    <i class="fa-solid fa-link mr-1"></i> Cổng dữ liệu &amp; Lab
                </a>
            </div>

            <form action="{{ route('resources.index') }}" method="GET" class="relative w-full sm:w-72">
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Tìm học phần, biểu mẫu..."
                       class="w-full bg-white border border-slate-300 rounded-md pl-3.5 pr-9 py-2 text-xs text-slate-800 focus:outline-none focus:border-[#003876]">
                <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#003876]" aria-label="Tìm học liệu">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </form>
        </div>

        @if($resources->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($resources as $res)
            <article class="card p-6 flex flex-col">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        @if($res->type === 'video')
                            <i class="fa-solid fa-circle-play text-lg"></i>
                        @elseif($res->type === 'link')
                            <i class="fa-solid fa-link text-lg"></i>
                        @else
                            <i class="fa-solid fa-file-pdf text-lg"></i>
                        @endif
                    </div>
                    @if($res->subject)
                    <span class="badge badge-blue">{{ $res->subject }}</span>
                    @endif
                </div>

                <h2 class="font-bold text-slate-900 text-base mb-2 leading-snug">{{ $res->title }}</h2>

                @if($res->description)
                <p class="text-slate-500 text-sm leading-relaxed mb-4 line-clamp-3">{{ $res->description }}</p>
                @endif

                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">
                        <i class="fa-solid fa-download mr-1"></i>{{ number_format($res->download_count) }} lượt truy cập
                    </span>

                    @if($res->file_path)
                        <a href="{{ route('resources.download', $res->id) }}" target="_blank"
                           class="font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            Tải tài liệu <i class="fa-solid fa-arrow-down"></i>
                        </a>
                    @elseif($res->external_url)
                        <a href="{{ route('resources.download', $res->id) }}" target="_blank" rel="noopener"
                           class="font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            Mở liên kết <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    @endif
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $resources->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-regular fa-folder-open text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Thư viện tài nguyên đang được cập nhật thêm tài liệu mới.</p>
        </div>
        @endif
    </div>
</section>

@endsection

