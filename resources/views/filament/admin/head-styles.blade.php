<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* Tổng thể font chữ & nền Hệ thống Quản trị Nội bộ – Khoa CNTT Đại học Thành Đô */
    body.fi-body {
        font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif !important;
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
    }

    /* Trang đăng nhập Admin (/admin/login) */
    .fi-simple-layout {
        background: linear-gradient(135deg, #001f42 0%, #003876 60%, #002b5c 100%) !important;
    }
    .fi-simple-main {
        border-top: 4px solid #f37021 !important;
        border-radius: 8px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35) !important;
    }
    .fi-simple-header .tdu-brand-sub {
        color: #f37021 !important;
    }
    .fi-simple-header .tdu-brand-title {
        color: #003876 !important;
    }

    /* Thanh Sidebar màu Xanh Navy đậm (#002b5c) chuẩn nhận diện Đại học Thành Đô – LUÔN HIỂN THỊ ĐẦY ĐỦ DANH MỤC (KHÔNG THU NHỎ CHỈ CÒN ICON) */
    #fi-main-sidebar {
        background-color: #002b5c !important;
        border-right: 1px solid #001f42 !important;
    }
    .fi-sidebar-header {
        background-color: #001f42 !important;
        border-bottom: 2px solid #f37021 !important;
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
    }
    /* Luôn hiển thị đầy đủ chữ danh mục, nhóm chức năng và badge trên Sidebar */
    #fi-main-sidebar .fi-sidebar-item-label,
    #fi-main-sidebar .fi-sidebar-group-label,
    #fi-main-sidebar .fi-sidebar-header-logo-ctn,
    #fi-main-sidebar .tdu-brand-wrap {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        width: auto !important;
    }
    #fi-main-sidebar .fi-sidebar-group-items {
        display: flex !important;
        flex-direction: column !important;
    }
    #fi-main-sidebar .fi-sidebar-item-badge-ctn,
    #fi-main-sidebar .fi-sidebar-item .fi-badge {
        display: inline-flex !important;
    }
    /* Ẩn các nút thu gọn sidebar sang chế độ chỉ còn icon */
    .fi-sidebar-group-collapse-button,
    .fi-sidebar-header button[x-on\:click*="sidebar"] {
        display: none !important;
    }

    /* Logo Brand trên Sidebar */
    .tdu-brand-wrap {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .tdu-brand-logo {
        width: 2.35rem;
        height: 2.35rem;
        object-fit: contain;
        background: #ffffff;
        border-radius: 9999px;
        padding: 2px;
        flex-shrink: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    }
    .tdu-brand-sub {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #fbbf24;
        line-height: 1.2;
    }
    .tdu-brand-title {
        font-size: 0.85rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.01em;
        color: #ffffff;
        line-height: 1.25;
    }

    /* Nhóm menu trên Sidebar */
    .fi-sidebar-group-label {
        color: #93c5fd !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 0.68rem !important;
        letter-spacing: 0.06em !important;
    }
    .fi-sidebar-group-collapse-button {
        color: #93c5fd !important;
    }

    /* Các mục menu trên Sidebar */
    .fi-sidebar-item-btn {
        border-radius: 6px !important;
        padding-top: 0.45rem !important;
        padding-bottom: 0.45rem !important;
        transition: all 0.15s ease !important;
    }
    .fi-sidebar-item-label {
        color: #e2e8f0 !important;
        font-weight: 500 !important;
        font-size: 0.84rem !important;
    }
    .fi-sidebar-item-icon {
        color: #93c5fd !important;
    }
    .fi-sidebar-item-btn:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }
    .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    /* Mục menu đang chọn (Active) */
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: #003876 !important;
        box-shadow: inset 3px 0 #f37021 !important;
    }
    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    /* Badge số lượng trên Sidebar */
    .fi-sidebar-item .fi-badge {
        background-color: rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        font-weight: 700 !important;
        font-size: 0.68rem !important;
    }
    .fi-sidebar-item.fi-active .fi-badge {
        background-color: #ffffff !important;
        color: #003876 !important;
    }

    /* Thanh Topbar trên cùng */
    nav.fi-topbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #cbd5e1 !important;
    }
    .tdu-topbar-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-right: 0.5rem;
    }
    .tdu-btn-orange {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #ffffff !important;
        background-color: #b74300;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .tdu-btn-orange:hover {
        background-color: #d95f16;
    }
    .tdu-btn-portal {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #003876 !important;
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .tdu-btn-portal:hover {
        background-color: #e2e8f0;
        border-color: #94a3b8;
    }

    /* Bàn làm việc Quản trị (Admin Workdesk Widget) */
    .tdu-workdesk {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .tdu-workdesk-header {
        background: linear-gradient(90deg, #002b5c 0%, #003876 100%);
        color: #ffffff;
        padding: 1.1rem 1.5rem;
        border-bottom: 3px solid #f37021;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .tdu-workdesk-brand {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    .tdu-workdesk-logo {
        width: 3.1rem;
        height: 3.1rem;
        object-fit: contain;
        background: #ffffff;
        border-radius: 9999px;
        padding: 3px;
        flex-shrink: 0;
    }
    .tdu-workdesk-kicker {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #fbbf24;
    }
    .tdu-workdesk-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0.1rem 0;
    }
    .tdu-workdesk-desc {
        font-size: 0.78rem;
        color: #e2e8f0;
    }
    .tdu-workdesk-meta {
        font-size: 0.76rem;
        color: #e2e8f0;
        text-align: right;
        line-height: 1.45;
    }
    .tdu-workdesk-body {
        padding: 1.15rem 1.5rem;
        background-color: #f8fafc;
    }
    .tdu-workdesk-section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #475569;
        margin-bottom: 0.65rem;
    }
    .tdu-workdesk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
    }
    .tdu-workdesk-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.85rem;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .tdu-workdesk-card:hover {
        border-color: #003876;
        background: #f0f7ff;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0, 56, 118, 0.08);
    }
    .tdu-workdesk-num {
        width: 2.2rem;
        height: 2.2rem;
        border-radius: 6px;
        background-color: #003876;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.8rem;
        flex-shrink: 0;
    }
    .tdu-workdesk-num.is-orange {
        background-color: #f37021;
    }
    .tdu-workdesk-card-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #003876;
        line-height: 1.25;
    }
    .tdu-workdesk-card-sub {
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 0.1rem;
    }

    /* Bảng dữ liệu & Khung nhập liệu rõ nét, vuông vức nghiêm túc */
    .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }
    .fi-wi-stats-overview-stat {
        border-top: 3px solid #003876 !important;
        background-color: #ffffff !important;
    }
    .fi-section-header {
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 0.85rem 1.25rem !important;
    }
    .fi-section-header-heading {
        color: #003876 !important;
        font-weight: 700 !important;
        font-size: 0.92rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.02em !important;
    }
    .fi-ta-header-cell {
        background-color: #f8fafc !important;
        color: #003876 !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 0.72rem !important;
    }
    nav.fi-topbar .tdu-brand-title { color: #003876 !important; }
    nav.fi-topbar .tdu-brand-sub { color: #9a3412 !important; }
    #fi-main-sidebar a:focus-visible,
    .tdu-cms-workdesk a:focus-visible {
        outline: 2px solid #fbbf24;
        outline-offset: 3px;
    }
    .tdu-cms-workdesk {
        background: #fff;
        border: 1px solid #dbe3ed;
        border-radius: 10px;
        padding: clamp(16px, 3vw, 28px);
        border-top: 4px solid #003876;
    }
    .tdu-cms-workdesk-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .tdu-cms-workdesk-kicker {
        color: #003876;
        font-size: .79rem;
        font-weight: 700;
    }
    .tdu-cms-workdesk h2 {
        color: #0f172a;
        font-size: clamp(1.25rem, 2.4vw, 1.7rem);
        font-weight: 700;
        overflow-wrap: anywhere;
        margin: 4px 0;
    }
    .tdu-cms-workdesk-date {
        color: #475569;
        font-size: .875rem;
    }
    .tdu-cms-workdesk-main-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .tdu-cms-workdesk-main-actions .fi-btn {
        min-height: 44px;
    }
    .tdu-cms-workdesk-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 145px), 1fr));
        gap: 8px;
        border-top: 1px solid #e2e8f0;
        margin-top: 20px;
        padding-top: 16px;
    }
    .tdu-cms-workdesk-links a {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #003876;
        font-size: .875rem;
        font-weight: 600;
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        background: #f8fafc;
        text-decoration: none;
    }
    .tdu-cms-workdesk-links a:hover {
        background: #e8eff8;
        border-color: #9fb3cc;
    }
    .tdu-cms-workdesk-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }
    @media (max-width: 480px) {
        .tdu-cms-workdesk-main-actions {
            width: 100%;
        }
        .tdu-cms-workdesk-main-actions .fi-btn {
            flex: 1 1 auto;
        }
        .tdu-cms-workdesk-links {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
<script>
    // Đảm bảo Sidebar Admin luôn mở rộng đầy đủ chữ danh mục (xóa trạng thái thu gọn cũ trong trình duyệt nếu có)
    try {
        localStorage.setItem('isOpen', 'true');
        localStorage.setItem('isOpenDesktop', 'true');
        localStorage.removeItem('collapsedGroups');
    } catch (e) {}
    document.addEventListener('alpine:init', () => {
        setTimeout(() => {
            if (window.Alpine && Alpine.store('sidebar')) {
                Alpine.store('sidebar').isOpen = true;
                Alpine.store('sidebar').isOpenDesktop = true;
                Alpine.store('sidebar').collapsedGroups = [];
            }
        }, 10);
    });
</script>
