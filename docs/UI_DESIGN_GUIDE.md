# UI DESIGN GUIDE – THANH DO IT
## Hướng dẫn thiết kế giao diện

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Trạng thái:** Bản thảo – Chờ xác nhận

---

## 1. TRIẾT LÝ THIẾT KẾ

Website THANH DO IT hướng tới phong cách **"Hiện đại – Chuyên nghiệp – Trẻ trung"**, phù hợp với một cổng thông tin đại học công nghệ:

- **Hiện đại:** Bố cục thoáng, nhiều khoảng trắng, dùng lưới (grid)
- **Chuyên nghiệp:** Màu sắc nhất quán, typography rõ ràng, nội dung có cấu trúc
- **Trẻ trung:** Màu xanh tươi sáng, hình ảnh sinh động, hiệu ứng mượt mà

**Nguyên tắc thiết kế:**
1. Nội dung là ưu tiên hàng đầu – không có hiệu ứng rối mắt
2. Mọi thứ có thể click được phải trông rõ ràng là có thể click
3. Responsive trước – thiết kế từ mobile lên desktop
4. Tốc độ tải trang ưu tiên hơn hiệu ứng phức tạp

---

## 2. HỆ THỐNG MÀU SẮC

### 2.1 Màu chủ đạo

| Tên | Mã màu | Tailwind | Sử dụng |
|-----|--------|----------|---------|
| **Primary Blue** | `#1E40AF` | `blue-800` | Header, nút chính, tiêu đề |
| **Primary Light** | `#3B82F6` | `blue-500` | Hover, accent, link |
| **Sky Blue** | `#0EA5E9` | `sky-500` | Badges, highlight |
| **White** | `#FFFFFF` | `white` | Nền trang, card |
| **Gray Light** | `#F8FAFC` | `slate-50` | Nền section phụ |
| **Gray Mid** | `#64748B` | `slate-500` | Text phụ, icon |
| **Dark** | `#0F172A` | `slate-900` | Text chính, footer |
| **Accent Gold** | `#F59E0B` | `amber-500` | Nổi bật, badge "mới" |
| **Success** | `#10B981` | `emerald-500` | Thành công, trạng thái tốt |
| **Danger** | `#EF4444` | `red-500` | Lỗi, cảnh báo |

### 2.2 Gradient chính

```css
/* Hero banner gradient */
background: linear-gradient(135deg, #1E3A8A 0%, #1E40AF 50%, #2563EB 100%);

/* Card hover gradient */
background: linear-gradient(180deg, transparent 60%, rgba(30, 64, 175, 0.9) 100%);

/* Footer gradient */
background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
```

### 2.3 Quy tắc sử dụng màu

```
Header:         bg-blue-800        text-white
Hero Section:   gradient blue
Nút chính:      bg-blue-600        hover:bg-blue-700
Nút phụ:        border-blue-600    text-blue-600
Section lẻ:     bg-white
Section chẵn:   bg-slate-50
Footer:         bg-slate-900       text-white
Badge mới:      bg-amber-100       text-amber-800
Text chính:     text-slate-900
Text phụ:       text-slate-500
Link:           text-blue-600      hover:text-blue-800
```

---

## 3. TYPOGRAPHY

### 3.1 Font chữ

```html
<!-- Google Fonts – thêm vào <head> -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

| Font | Lý do chọn |
|------|-----------|
| **Be Vietnam Pro** | Hỗ trợ tiếng Việt hoàn hảo, hiện đại, dễ đọc |

### 3.2 Thang kích cỡ chữ (Tailwind)

| Element | Class Tailwind | Kích cỡ |
|---------|----------------|---------|
| H1 – Tiêu đề trang | `text-4xl md:text-5xl font-bold` | 36–48px |
| H2 – Tiêu đề section | `text-3xl font-bold` | 30px |
| H3 – Tiêu đề card | `text-xl font-semibold` | 20px |
| H4 – Tiêu đề phụ | `text-lg font-semibold` | 18px |
| Body | `text-base` | 16px |
| Small | `text-sm` | 14px |
| Caption | `text-xs` | 12px |

### 3.3 Quy tắc typography

```
Font weight:
  300 – Text mô tả dài, nhẹ
  400 – Body text thông thường
  500 – Label, navigation
  600 – Tiêu đề card, button
  700 – Tiêu đề section
  800 – Hero title, H1

Line height:
  Heading: leading-tight (1.25)
  Body:    leading-relaxed (1.625)
  
Letter spacing:
  Heading lớn: tracking-tight
  BADGE/LABEL: tracking-widest uppercase
```

---

## 4. SPACING & LAYOUT

### 4.1 Container

```html
<!-- Container chuẩn -->
<div class="container mx-auto px-4 md:px-6 lg:px-8 max-w-7xl">
```

### 4.2 Section spacing

```css
/* Section padding dọc */
.section { padding: 4rem 0; }         /* py-16 */
.section-sm { padding: 2.5rem 0; }    /* py-10 */
.section-lg { padding: 6rem 0; }      /* py-24 */
```

### 4.3 Grid layout

```html
<!-- Grid bài viết -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<!-- Grid giảng viên -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

<!-- Grid doanh nghiệp -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
```

---

## 5. COMPONENTS CHÍNH

### 5.1 Header / Navigation

```
┌────────────────────────────────────────────────────────────────┐
│  [LOGO] THANH DO IT     Trang chủ | Giới thiệu | CT Đào tạo   │
│         Đại học Thành Đô          | Tin tức | Giảng viên | ... │
│                                                   [🔍 Tìm kiếm]│
└────────────────────────────────────────────────────────────────┘
```

**Desktop:** Logo trái + Menu ngang + Icon tìm kiếm  
**Mobile:** Logo trái + Hamburger menu (dropdown đầy đủ)

**Styling:**
```css
header {
  background: #1E40AF;    /* bg-blue-800 */
  position: sticky;
  top: 0;
  z-index: 50;
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
}

nav a {
  color: rgba(255,255,255,0.85);
  transition: color 0.2s;
}
nav a:hover, nav a.active {
  color: white;
  border-bottom: 2px solid #60A5FA;  /* blue-400 */
}
```

---

### 5.2 Hero Banner (Trang chủ)

```
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │                                                         │  │
│  │  [Gradient Blue Background + Overlay Image]            │  │
│  │                                                         │  │
│  │  🎓 NGÀNH CÔNG NGHỆ THÔNG TIN                          │  │
│  │     TRƯỜNG ĐẠI HỌC THÀNH ĐÔ                            │  │
│  │                                                         │  │
│  │  Đào tạo kỹ sư CNTT ứng dụng,                          │  │
│  │  sẵn sàng cho thị trường lao động                       │  │
│  │                                                         │  │
│  │  [Khám phá ngành học]  [Đăng ký tư vấn]               │  │
│  │                                                         │  │
│  │  ─────────────────────────────────────────             │  │
│  │  200+ Sinh viên  |  15+ Giảng viên  |  50+ Doanh nghiệp│  │
│  │                                                         │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

**Styling:** Full-width, min-height 85vh, gradient overlay trên ảnh background

---

### 5.3 Card Bài viết

```
┌──────────────────────────┐
│   [Ảnh thumbnail 16:9]   │
│                          │
├──────────────────────────┤
│ [Badge: Danh mục]        │
│                          │
│ Tiêu đề bài viết dài hai │
│ dòng tối đa              │
│                          │
│ Mô tả ngắn tối đa 3 dòng │
│ của bài viết này...      │
│                          │
│ 📅 01/11/2026  👤 Admin  │
│                          │
│          [Đọc thêm →]   │
└──────────────────────────┘
```

**CSS:**
```css
.post-card {
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  transition: transform 0.2s, box-shadow 0.2s;
}
.post-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
```

---

### 5.4 Card Giảng viên

```
┌──────────────────────────┐
│                          │
│    [Ảnh tròn 120x120]    │
│                          │
│    TS. Nguyễn Văn A      │
│    Tiến sĩ               │
│                          │
│  Chuyên môn: Lập trình   │
│  Web, Trí tuệ nhân tạo  │
│                          │
│      [Xem chi tiết]      │
└──────────────────────────┘
```

**Ảnh giảng viên:** Bo tròn `rounded-full`, viền xanh `ring-2 ring-blue-500`

---

### 5.5 Card Dự án sinh viên

```
┌──────────────────────────┐
│   [Ảnh dự án 16:9]       │
│          [FEATURED ⭐]    │  ← Badge góc phải nếu nổi bật
├──────────────────────────┤
│ Tên Dự Án Sinh Viên      │
│                          │
│ [React] [Laravel] [MySQL]│  ← Technology badges
│                          │
│ Nhóm: Nguyễn A, Trần B  │
│ GVHD: ThS. Nguyễn C     │
│                          │
│ [🔗 Demo]  [📂 GitHub]   │
└──────────────────────────┘
```

---

### 5.6 Section Đối tác

```
─────────────────────────────────────────────
     ĐỐI TÁC DOANH NGHIỆP
─────────────────────────────────────────────
  [Logo] [Logo] [Logo] [Logo] [Logo] [Logo]
  (grayscale → màu khi hover)
─────────────────────────────────────────────
```

---

### 5.7 Form Tư vấn tuyển sinh

```
┌────────────────────────────────────────────┐
│   ĐĂNG KÝ TƯ VẤN TUYỂN SINH               │
│   Chúng tôi sẽ liên hệ trong 24 giờ      │
│                                            │
│   Họ và tên *    [___________________]    │
│   Số điện thoại * [___________________]   │
│   Email          [___________________]    │
│   Trường THPT    [___________________]    │
│   Nội dung       [▼ Chọn chủ đề...]      │
│                  [___________________]    │
│                  [___________________]    │
│                                            │
│           [  GỬI ĐĂNG KÝ →  ]            │
│                                            │
│  🔒 Thông tin được bảo mật tuyệt đối     │
└────────────────────────────────────────────┘
```

---

### 5.8 Footer

```
┌────────────────────────────────────────────────────────────────┐
│  THANH DO IT                                                   │
│  Ngành Công nghệ thông tin – Đại học Thành Đô                  │
│                                                                │
│  LIÊN KẾT NHANH    CHUYÊN MỤC        LIÊN HỆ                  │
│  Trang chủ         Tin tức           📧 email@thanhdo.edu.vn  │
│  Giới thiệu        Giảng viên        📞 (024) xxx-xxxx        │
│  CT Đào tạo        Dự án SV          📍 [Địa chỉ trường]     │
│  Tuyển sinh        Nghiên cứu        🗺️ Xem bản đồ          │
│  Liên hệ           Doanh nghiệp                               │
│                                                                │
│  ─────────────────────────────────────────────────────────    │
│  © 2024 Khoa CNTT – Đại học Thành Đô. All rights reserved.   │
└────────────────────────────────────────────────────────────────┘
```

---

## 6. RESPONSIVE BREAKPOINTS

Sử dụng breakpoints mặc định của Tailwind CSS:

| Breakpoint | Tailwind prefix | Độ rộng |
|-----------|-----------------|---------|
| Mobile | (default) | < 640px |
| Small tablet | `sm:` | ≥ 640px |
| Tablet | `md:` | ≥ 768px |
| Desktop | `lg:` | ≥ 1024px |
| Large desktop | `xl:` | ≥ 1280px |

**Hành vi responsive:**

| Element | Mobile | Tablet | Desktop |
|---------|--------|--------|---------|
| Menu | Hamburger | Hamburger | Ngang |
| Hero | 1 cột, nhỏ hơn | 1 cột | 2 cột |
| Grid bài viết | 1 cột | 2 cột | 3 cột |
| Grid giảng viên | 2 cột | 3 cột | 4 cột |
| Grid đối tác | 2 cột | 4 cột | 6 cột |
| Sidebar (chi tiết) | Ẩn | Ẩn | Hiện |

---

## 7. HIỆU ỨNG VÀ ANIMATION

### 7.1 Hiệu ứng được phép dùng (nhẹ, có mục đích)

| Hiệu ứng | Áp dụng cho | CSS/Class |
|----------|------------|-----------|
| Hover lift | Card bài viết, dự án | `hover:-translate-y-1 transition-transform` |
| Hover shadow | Card | `hover:shadow-lg transition-shadow` |
| Color transition | Link, nút | `transition-colors duration-200` |
| Fade in | Section khi scroll | Intersection Observer + CSS |
| Scale | Logo đối tác (hover) | `hover:scale-105 grayscale hover:grayscale-0` |
| Underline slide | Menu link | `border-b-2 border-transparent hover:border-blue-400` |

### 7.2 Hiệu ứng KHÔNG dùng

- ❌ Parallax scrolling phức tạp
- ❌ Auto-play video background
- ❌ Nhiều animation cùng lúc
- ❌ Loading spinner cho mỗi section
- ❌ Typewriter effect
- ❌ Particle effects

---

## 8. ICON SYSTEM

Sử dụng **Font Awesome 6** (Free):

```html
<!-- Thêm vào <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
```

**Các icon chính:**
```
📰 Tin tức:        fa-newspaper
👨‍🏫 Giảng viên:   fa-chalkboard-teacher
🎓 Dự án SV:       fa-graduation-cap
🔬 Nghiên cứu:     fa-flask
🏢 Doanh nghiệp:   fa-building
📂 Tài nguyên:     fa-folder-open
📞 Liên hệ:        fa-phone
📧 Email:          fa-envelope
📍 Địa chỉ:        fa-map-marker-alt
🔗 Link ngoài:     fa-external-link-alt
📅 Ngày tháng:     fa-calendar-alt
👤 Tác giả:        fa-user
🔍 Tìm kiếm:       fa-search
☰  Menu:           fa-bars
✕  Đóng:           fa-times
→  Đọc thêm:       fa-arrow-right
```

---

## 9. TRẠNG THÁI UI

### 9.1 Loading State

```html
<!-- Spinner nhỏ cho form submit -->
<button class="...">
  <span class="fa-spin fa-spinner fa-fw mr-2"></span>
  Đang gửi...
</button>
```

### 9.2 Empty State

```html
<!-- Khi không có bài viết -->
<div class="text-center py-16">
  <i class="fa-regular fa-folder-open text-6xl text-slate-300"></i>
  <p class="mt-4 text-slate-500">Chưa có nội dung nào.</p>
</div>
```

### 9.3 Success / Error Notification

```html
<!-- Flash message thành công -->
<div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg">
  ✅ Đăng ký tư vấn thành công! Chúng tôi sẽ liên hệ sớm.
</div>

<!-- Flash message lỗi -->
<div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
  ❌ Vui lòng kiểm tra lại thông tin.
</div>
```

---

## 10. PLACEHOLDER & ASSETS

### 10.1 Placeholder hình ảnh

Khi chưa có ảnh thực, dùng placeholder có text:

```html
<!-- Ảnh bài viết placeholder -->
<div class="bg-blue-100 aspect-video flex items-center justify-center">
  <span class="text-blue-400 text-sm">Ảnh bài viết</span>
</div>

<!-- Avatar giảng viên placeholder -->
<div class="w-24 h-24 rounded-full bg-blue-200 flex items-center justify-center">
  <i class="fa-regular fa-user text-blue-400 text-3xl"></i>
</div>
```

### 10.2 Logo trường

> ⚠️ **Không tự tạo logo chính thức.** Sử dụng text placeholder cho đến khi có file logo chính thức từ nhà trường.

```html
<!-- Logo placeholder -->
<div class="flex items-center gap-3">
  <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
    <span class="text-blue-800 font-bold text-xs">ĐTĐ</span>
  </div>
  <div>
    <div class="text-white font-bold text-lg leading-tight">THANH DO IT</div>
    <div class="text-blue-200 text-xs">Đại học Thành Đô</div>
  </div>
</div>
```

---

## 11. PRINT STYLE

Cho phép in trang bài viết gọn gàng:

```css
@media print {
  header, footer, nav, .sidebar, .related-posts { display: none; }
  body { font-size: 12pt; color: black; }
  a { text-decoration: underline; }
}
```

---

## 12. ACCESSIBILITY (A11Y)

| Yêu cầu | Cách thực hiện |
|---------|----------------|
| Alt text ảnh | `alt="{{ $post->title }}"` luôn có |
| Contrast màu | Blue-800 trên trắng đạt WCAG AA |
| Focus visible | Không tắt outline mặc định |
| Form labels | Mỗi input có `<label>` tương ứng |
| Semantic HTML | `<header>`, `<main>`, `<nav>`, `<footer>`, `<article>` |
| ARIA | Thêm `aria-label` cho icon buttons |

---

*Tài liệu này cần được xác nhận bởi chủ dự án trước khi triển khai.*
