@extends('layouts.app')

@section('title', $partner->name . ' – Doanh nghiệp đối tác')
@section('description', $partner->description ?: 'Thông tin hợp tác đào tạo và tuyển dụng giữa Khoa CNTT Đại học Thành Đô và ' . $partner->name)

@section('content')

<section class="bg-slate-900 text-white py-12">
    <div class="container max-w-4xl">
        <nav class="text-sm text-slate-400 mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('partners.index') }}" class="hover:text-white transition-colors">Doanh nghiệp đối tác</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-white">{{ $partner->name }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <div class="w-20 h-20 rounded-2xl bg-white flex items-center justify-center p-3 shrink-0">
                @if($partner->logo)
                    <img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" class="max-h-14 max-w-full object-contain">
                @else
                    <i class="fa-solid fa-building text-blue-700 text-3xl"></i>
                @endif
            </div>
            <div>
                <span class="badge bg-blue-600 text-white mb-2">Đối tác doanh nghiệp</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $partner->name }}</h1>
                @if($partner->website_url)
                <a href="{{ $partner->website_url }}" target="_blank" rel="noopener" class="text-blue-300 hover:underline text-sm inline-flex items-center gap-1.5 mt-1">
                    <i class="fa-solid fa-globe"></i> {{ $partner->website_url }}
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container max-w-4xl space-y-8">
        @if($partner->description)
        <div>
            <h2 class="text-xl font-bold text-slate-900 mb-3">Giới thiệu doanh nghiệp</h2>
            <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $partner->description }}</p>
        </div>
        @endif

        @if($partner->cooperation)
        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
            <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-handshake text-blue-600"></i> Hoạt động hợp tác cùng Khoa CNTT
            </h2>
            <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $partner->cooperation }}</div>
        </div>
        @endif

        @if($partner->internship_info)
        <div class="p-6 rounded-2xl bg-blue-50/60 border border-blue-100">
            <h2 class="text-xl font-bold text-slate-900 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-briefcase text-blue-600"></i> Cơ hội thực tập & Tuyển dụng sinh viên
            </h2>
            <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $partner->internship_info }}</div>
        </div>
        @endif

        <div class="pt-6 border-t border-slate-100">
            <a href="{{ route('partners.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách doanh nghiệp đối tác
            </a>
        </div>
    </div>
</section>

@endsection

