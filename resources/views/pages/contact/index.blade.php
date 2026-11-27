@extends('layouts.app')

@section('title', 'Liên hệ Văn phòng Khoa Công nghệ thông tin – Đại học Thành Đô')
@section('description', 'Thông tin liên hệ chính thức Văn phòng Khoa Công nghệ thông tin – Trường Đại học Thành Đô (Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội).')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Liên hệ Khoa CNTT</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">
            Liên hệ Khoa Công nghệ thông tin – Trường Đại học Thành Đô
        </h1>
    </div>
</section>

<section class="py-12">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- Cột trái: Thông tin Văn phòng Khoa chuẩn thanhdo.edu.vn --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-slate-50 border border-slate-200 p-6">
                    <div class="portal-heading">
                        <h2 class="portal-heading-title text-base">Thông tin Đơn vị</h2>
                    </div>

                    @php
                        $contactAddress     = \App\Models\SiteSetting::get('address', 'Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội');
                        $contactPhone       = \App\Models\SiteSetting::get('phone', '(+84) 934 078 668 | (024) 3386 1601');
                        $contactEmail       = \App\Models\SiteSetting::get('email', 'daihocthanhdo@thanhdouni.edu.vn');
                        $contactWebsite     = \App\Models\SiteSetting::get('website', 'https://thanhdo.edu.vn');
                        $contactWebsiteHost = preg_replace('#^https?://#', '', rtrim((string) $contactWebsite, '/'));
                    @endphp

                    <dl class="divide-y divide-slate-200 text-sm">
                        <div class="py-3.5 first:pt-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Địa chỉ Trường Đại học Thành Đô</dt>
                            <dd class="text-slate-900 font-medium mt-1">{{ $contactAddress }}</dd>
                        </div>
                        <div class="py-3.5">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Văn phòng Khoa &amp; Phòng Lab</dt>
                            <dd class="text-slate-900 font-medium mt-1">Tầng 3, Nhà A &amp; Phòng Samsung – Thành Đô Lab</dd>
                        </div>
                        <div class="py-3.5">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Điện thoại liên hệ</dt>
                            <dd class="text-slate-900 font-medium mt-1">{{ $contactPhone }}</dd>
                        </div>
                        <div class="py-3.5">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email &amp; Website chính thức</dt>
                            <dd class="text-slate-900 font-medium mt-1">
                                {{ $contactEmail }} • <a href="{{ $contactWebsite }}" target="_blank" rel="noopener" class="text-[#003876] font-semibold hover:underline">{{ $contactWebsiteHost }}</a>
                            </dd>
                        </div>
                        <div class="py-3.5 last:pb-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Giờ làm việc hành chính</dt>
                            <dd class="text-slate-900 font-medium mt-1">Thứ 2 – Thứ 7: 08:00 – 17:00</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Cột phải: Gửi tin nhắn liên hệ công tác / hợp tác --}}
            <div class="lg:col-span-7">
                <div class="card p-6 sm:p-8">
                    <div class="portal-heading">
                        <h2 class="portal-heading-title text-base">Gửi thông tin liên hệ &amp; Hợp tác Doanh nghiệp</h2>
                    </div>
                    <p class="text-slate-600 text-sm mb-5">
                        Dành cho sinh viên Thadoer, cựu sinh viên hoặc quý doanh nghiệp, đối tác có nhu cầu liên hệ công tác, hợp tác Học kỳ doanh nghiệp (WILL) và nghiên cứu khoa học với Khoa CNTT.
                    </p>

                    @if(session('success'))
                    <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Họ và tên người liên hệ <span class="text-red-500">*</span></label>
                                <input type="text" name="full_name" placeholder="Nhập họ và tên"
                                       value="{{ old('full_name') }}"
                                       class="input-field @error('full_name') border-red-400 @enderror">
                                @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Số điện thoại <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" placeholder="09xxxxxxxx"
                                       value="{{ old('phone') }}"
                                       class="input-field @error('phone') border-red-400 @enderror">
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email</label>
                                <input type="email" name="email" placeholder="email@example.com"
                                       value="{{ old('email') }}"
                                       class="input-field @error('email') border-red-400 @enderror">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Chủ đề liên hệ</label>
                                <select name="topic" class="input-field">
                                    <option value="Hợp tác Học kỳ Doanh nghiệp (WILL)">Hợp tác Học kỳ Doanh nghiệp (WILL)</option>
                                    <option value="Liên hệ công tác & Học vụ Khoa CNTT">Liên hệ công tác &amp; Học vụ Khoa CNTT</option>
                                    <option value="Nghiên cứu khoa học & Thado Techfest">Nghiên cứu khoa học &amp; Thado Techfest</option>
                                    <option value="Chương trình Liên kết 2+2 ĐH Tongmyong">Chương trình Liên kết 2+2 ĐH Tongmyong</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Nội dung trao đổi</label>
                            <textarea name="message" rows="4" placeholder="Nhập nội dung cần trao đổi với Văn phòng Khoa CNTT – Trường Đại học Thành Đô..."
                                      class="input-field resize-none">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-paper-plane"></i>
                            Gửi thông tin liên hệ
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
