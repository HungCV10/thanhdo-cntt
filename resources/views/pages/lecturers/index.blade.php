@extends('layouts.app')

@section('title', 'Đội ngũ giảng viên CNTT')
@section('description', 'Đội ngũ Tiến sĩ, Thạc sĩ và chuyên gia công nghệ giàu kinh nghiệm giảng dạy, nghiên cứu tại Khoa Công nghệ thông tin – Trường Đại học Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Đội ngũ Cán bộ – Giảng viên</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">Đội ngũ Cán bộ – Giảng viên Khoa CNTT</h1>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="container">
        @if($lecturers->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($lecturers as $lecturer)
            <a href="{{ route('lecturers.show', $lecturer->slug) }}" class="card p-6 text-center group flex flex-col items-center">
                <div class="w-28 h-28 rounded-full overflow-hidden ring-4 ring-blue-100 group-hover:ring-blue-500 transition-all mb-4">
                    @if($lecturer->avatar)
                        <img src="{{ asset('storage/'.$lecturer->avatar) }}"
                             alt="{{ $lecturer->full_name }}"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                            <i class="fa-regular fa-user text-blue-500 text-3xl"></i>
                        </div>
                    @endif
                </div>

                <h3 class="font-bold text-slate-900 text-lg group-hover:text-blue-600 transition-colors">
                    {{ $lecturer->display_title }}
                </h3>

                @if($lecturer->position)
                <span class="badge badge-blue mt-1.5 mb-2">{{ $lecturer->position }}</span>
                @endif

                @if($lecturer->specialization)
                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mt-1">
                    <strong class="text-slate-700">Chuyên môn:</strong> {{ $lecturer->specialization }}
                </p>
                @endif

                @if($lecturer->email)
                <p class="text-xs text-slate-400 mt-3 pt-3 border-t border-slate-100 w-full truncate">
                    <i class="fa-regular fa-envelope mr-1 text-blue-500"></i>{{ $lecturer->email }}
                </p>
                @endif
            </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $lecturers->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100">
            <i class="fa-solid fa-chalkboard-user text-5xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Chưa có thông tin giảng viên.</p>
        </div>
        @endif
    </div>
</section>

@endsection

