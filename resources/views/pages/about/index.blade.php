@extends('layouts.app')

@section('title', 'Giới thiệu Khoa Công nghệ thông tin – Trường Đại học Thành Đô')
@section('description', 'Lịch sử phát triển từ 30/11/2004, triết lý giáo dục Trí – Năng – Nhân – Hòa, mô hình WILL (Học kỳ doanh nghiệp 20 tín chỉ) và định hướng đào tạo Khoa học Dữ liệu & Hệ thống Thông tin tại Khoa CNTT – ĐH Thành Đô.')

@section('content')

{{-- ===== PAGE HEADER CHUẨN CỔNG THÔNG TIN ĐẠI HỌC ===== --}}
<section class="bg-[#003876] text-white py-8 border-b-4 border-[#f37021]">
    <div class="container">
        <nav class="text-xs text-slate-300 mb-2 flex items-center gap-2 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Trang chủ</a>
            <i class="fa-solid fa-angle-right text-[10px]"></i>
            <span class="text-amber-400 font-bold">Giới thiệu Khoa CNTT</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-tight">
            Giới thiệu Khoa Công nghệ thông tin – Trường Đại học Thành Đô
        </h1>
        <p class="text-slate-200 text-sm mt-1 max-w-3xl">
            Thành lập từ ngày 30/11/2004 • Mã ngành đào tạo Kỹ sư: 7480201 • Triết lý giáo dục: "Trí – Năng – Nhân – Hòa"
        </p>
    </div>
</section>

{{-- ===== 1. LỊCH SỬ HÌNH THÀNH & TỔNG QUAN ===== --}}
<section class="py-12 bg-white border-b border-slate-200">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                <div class="portal-heading">
                    <h2 class="portal-heading-title">Lịch sử Phát triển &amp; Sứ mệnh Đào tạo</h2>
                </div>
                <div class="space-y-4 text-sm sm:text-base text-slate-700 leading-relaxed">
                    <p>
                        <strong>Khoa Công nghệ thông tin – Trường Đại học Thành Đô</strong> được thành lập từ ngày <strong>30/11/2004</strong> (tiền thân là Trường Cao đẳng Công nghệ Thành Đô) và là một trong những trụ cột đào tạo kỹ thuật lâu năm, uy tín của Nhà trường tại Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội.
                    </p>
                    <p>
                        Bám sát triết lý giáo dục <strong>"Trí – Năng – Nhân – Hòa"</strong> (<em>Phát triển trí tuệ – Nâng cao năng lực – Rèn luyện nhân cách – Kiến tạo hòa hợp</em>) và mô hình đào tạo gắn kết thực tiễn <strong>WILL (Work-Integrated Learning and Living)</strong>, Khoa tập trung đào tạo Kỹ sư Công nghệ thông tin (Mã ngành <strong>7480201</strong> – 150 tín chỉ) với <strong>02 ngành/định hướng chuyên sâu mũi nhọn</strong>:
                    </p>
                    <ul class="space-y-2 pl-4 border-l-4 border-[#f37021] bg-slate-50 p-4 rounded-r-md text-sm">
                        <li>• <strong>Khoa học Dữ liệu &amp; Trí tuệ nhân tạo (Data Science &amp; AI):</strong> Khai phá dữ liệu lớn, học máy, học sâu và phân tích dữ liệu phục vụ chuyển đổi số.</li>
                        <li>• <strong>Hệ thống Thông tin (Information Systems):</strong> Phân tích, thiết kế, vận hành và quản trị các hệ thống thông tin trong doanh nghiệp và tổ chức.</li>
                    </ul>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-200">
                    @foreach([
                        ['value' => '30/11/2004', 'label' => 'Ngày thành lập Khoa'],
                        ['value' => '7480201',    'label' => 'Mã ngành Kỹ sư CNTT'],
                        ['value' => '150 Tín chỉ','label' => 'Khung chương trình'],
                        ['value' => '20 Tín chỉ', 'label' => 'Học kỳ Doanh nghiệp'],
                    ] as $stat)
                    <div class="bg-slate-50 rounded-md p-3.5 border border-slate-200 text-center">
                        <div class="text-lg font-extrabold text-[#003876]">{{ $stat['value'] }}</div>
                        <div class="text-xs text-slate-600 mt-1">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Cột phải: Thông tin Đơn vị & Hạ tầng Phòng Lab Thực hành --}}
            <div class="lg:col-span-5">
                <div class="bg-slate-50 border border-slate-200 p-6">
                    <div class="portal-heading mb-4">
                        <h3 class="portal-heading-title text-base">Thông tin Đào tạo &amp; Hạ tầng Thực hành</h3>
                    </div>
                    <dl class="divide-y divide-slate-200 text-sm">
                        <div class="py-3 first:pt-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Danh hiệu cấp bằng</dt>
                            <dd class="text-slate-800 font-medium mt-0.5">Kỹ sư Công nghệ thông tin (Mã ngành 7480201 – 150 tín chỉ)</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hệ thống Phòng Lab</dt>
                            <dd class="text-slate-800 font-medium mt-0.5">Phòng Samsung – Thành Đô Lab, Phòng Lab Khoa học Dữ liệu &amp; Hệ thống Thông tin</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Học kỳ Doanh nghiệp (WILL)</dt>
                            <dd class="text-slate-800 font-medium mt-0.5">20 tín chỉ (3–6 tháng) thực tập thực tế tại Samsung, LG Display, FPT Software, Viettel, VNPT</dd>
                        </div>
                        <div class="py-3 last:pb-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Liên kết Quốc tế</dt>
                            <dd class="text-slate-800 font-medium mt-0.5">Chương trình đào tạo song bằng 2+2 và 1+3 với Đại học Tongmyong (Hàn Quốc)</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== 2. BỐN GIÁ TRỊ CỐT LÕI: TRÍ – NĂNG – NHÂN – HÒA ===== --}}
<section class="py-12">
    <div class="container">
        <div class="portal-heading">
            <h2 class="portal-heading-title">Triết lý Giáo dục Đại học Thành Đô: "Trí – Năng – Nhân – Hòa"</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['word' => 'TRÍ',  'sub' => 'Phát triển về trí tuệ',  'desc' => 'Nắm vững kiến thức nền tảng khoa học máy tính, tư duy phân tích dữ liệu lớn và kiến trúc hệ thống thông tin hiện đại.'],
                ['word' => 'NĂNG', 'sub' => 'Nâng cao năng lực',       'desc' => 'Làm chủ kỹ năng thực hành nghề nghiệp qua Học kỳ doanh nghiệp (WILL), giải quyết trực tiếp bài toán chuyển đổi số.'],
                ['word' => 'NHÂN', 'sub' => 'Rèn luyện nhân cách',     'desc' => 'Đề cao đạo đức nghề nghiệp CNTT, trách nhiệm bảo mật dữ liệu và thái độ làm việc chuyên nghiệp, tận tâm.'],
                ['word' => 'HÒA',  'sub' => 'Kiến tạo hòa hợp',        'desc' => 'Khả năng làm việc nhóm đa văn hóa, hội nhập quốc tế và kết nối hài hòa giữa công nghệ với cộng đồng.'],
            ] as $p)
            <div class="card p-5 border-t-4 border-t-[#003876]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-2xl font-extrabold text-[#003876]">{{ $p['word'] }}</span>
                    <span class="badge-orange">{{ $p['sub'] }}</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $p['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
