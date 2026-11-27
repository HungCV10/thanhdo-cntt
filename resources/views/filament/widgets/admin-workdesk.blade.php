<x-filament-widgets::widget>
    <div class="tdu-workdesk">
        {{-- Thanh tiêu đề Bàn làm việc Quản trị đồng bộ thanhdo.edu.vn --}}
        <div class="tdu-workdesk-header">
            <div class="tdu-workdesk-brand">
                <div style="background:#ffffff;border-radius:8px;padding:6px 10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                    <img src="https://thanhdo.edu.vn/wp-content/themes/ThanhDoUniversary/images/logo.svg"
                         onerror="this.onerror=null;this.src='{{ asset('images/logo-thanhdo.svg') }}';"
                         alt="Logo Trường Đại học Thành Đô"
                         style="height:2.75rem;width:auto;max-width:140px;object-fit:contain;">
                </div>
                <div>
                    <div class="tdu-workdesk-kicker">
                        TRƯỜNG ĐẠI HỌC THÀNH ĐÔ (THANHDO.EDU.VN) • KHOA CÔNG NGHỆ THÔNG TIN
                    </div>
                    <h2 class="tdu-workdesk-title">
                        HỆ THỐNG QUẢN TRỊ CỔNG THÔNG TIN ĐÀO TẠO &amp; HỌC THUẬT (MÃ NGÀNH 7480201)
                    </h2>
                    <div class="tdu-workdesk-desc">
                        Chuyên ngành: <strong>Khoa học Dữ liệu</strong> &amp; <strong>Hệ thống Thông tin</strong> • Triết lý giáo dục: <strong>Trí – Năng – Nhân – Hòa</strong>
                    </div>
                </div>
            </div>

            <div class="tdu-workdesk-meta">
                <div>Cán bộ quản trị: <strong style="color: #fff;">{{ auth()->user()?->name ?? 'Quản trị viên' }}</strong></div>
                <div style="color: #fbbf24;">Km15, QL32, Kim Chung, Hoài Đức, Hà Nội • {{ now()->format('d/m/Y') }}</div>
            </div>
        </div>

        {{-- Lối tắt Thao tác nghiệp vụ nhanh --}}
        <div class="tdu-workdesk-body">
            <div class="tdu-workdesk-section-label">
                Thao tác nghiệp vụ nhanh dành cho Quản trị viên Khoa CNTT:
            </div>
            <div class="tdu-workdesk-grid">
                <a href="{{ url('/admin/posts') }}" class="tdu-workdesk-card" style="border-color:#f37021;background:#fffaf5;">
                    <div class="tdu-workdesk-num is-orange">01</div>
                    <div>
                        <div class="tdu-workdesk-card-title" style="color:#c2410c;">📥 Import Bài Giảng viên</div>
                        <div class="tdu-workdesk-card-sub">Nạp file .docx / .html giữ nguyên bố cục</div>
                    </div>
                </a>

                <a href="{{ url('/admin/posts/create') }}" class="tdu-workdesk-card">
                    <div class="tdu-workdesk-num">02</div>
                    <div>
                        <div class="tdu-workdesk-card-title">+ Đăng Tin tức Khoa</div>
                        <div class="tdu-workdesk-card-sub">Hoạt động Thadoer &amp; Học kỳ WILL</div>
                    </div>
                </a>

                <a href="{{ url('/admin/events/create') }}" class="tdu-workdesk-card">
                    <div class="tdu-workdesk-num">03</div>
                    <div>
                        <div class="tdu-workdesk-card-title">+ Sự kiện / Thado Techfest</div>
                        <div class="tdu-workdesk-card-sub">Hội thảo học thuật, Company Tour</div>
                    </div>
                </a>

                <a href="{{ url('/admin/student-projects/create') }}" class="tdu-workdesk-card">
                    <div class="tdu-workdesk-num">04</div>
                    <div>
                        <div class="tdu-workdesk-card-title">+ Đồ án Thadoer (KHDL/HTTT)</div>
                        <div class="tdu-workdesk-card-sub">Sản phẩm AI &amp; Đồ án tốt nghiệp</div>
                    </div>
                </a>

                <a href="{{ url('/admin/research-projects/create') }}" class="tdu-workdesk-card">
                    <div class="tdu-workdesk-num">05</div>
                    <div>
                        <div class="tdu-workdesk-card-title">+ Đề tài Nghiên cứu KH</div>
                        <div class="tdu-workdesk-card-sub">Công bố khoa học &amp; Đề tài cấp Khoa/Trường</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
