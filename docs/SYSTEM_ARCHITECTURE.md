# SYSTEM ARCHITECTURE – THANH DO IT
## Kiến trúc hệ thống

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Trạng thái:** Bản thảo – Chờ xác nhận

---

## 1. TỔNG QUAN KIẾN TRÚC

Website THANH DO IT sử dụng kiến trúc **Monolithic MVC** truyền thống của Laravel – phù hợp với quy mô dự án vừa nhỏ, dễ bảo trì và phát triển theo từng bước.

```
┌─────────────────────────────────────────────────────────────┐
│                        BROWSER (CLIENT)                      │
│         Desktop / Tablet / Mobile                           │
└───────────────────────────┬─────────────────────────────────┘
                            │  HTTP Request / Response
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                        WEB SERVER                           │
│                   Apache / Nginx                            │
│              (xử lý request tĩnh & dynamic)                │
└───────────────────────────┬─────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                     LARAVEL APPLICATION                     │
│  ┌──────────┐  ┌──────────────┐  ┌───────────────────────┐ │
│  │  Routes  │→ │  Middleware  │→ │      Controller       │ │
│  │ web.php  │  │  (Auth, etc) │  │  (xử lý logic)        │ │
│  └──────────┘  └──────────────┘  └──────────┬────────────┘ │
│                                             │               │
│         ┌───────────────────────────────────┤               │
│         ▼                                   ▼               │
│  ┌─────────────┐                   ┌──────────────┐         │
│  │   Model     │                   │     View     │         │
│  │  (Eloquent) │                   │  (Blade TPL) │         │
│  └──────┬──────┘                   └──────────────┘         │
│         │                                                   │
│  ┌──────▼──────┐  ┌────────────┐  ┌──────────────────────┐ │
│  │   MySQL DB  │  │  Storage   │  │  Filament CMS /admin │ │
│  │  (database) │  │  (files)   │  │  (quản trị nội dung) │ │
│  └─────────────┘  └────────────┘  └──────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

---

## 2. LUỒNG XỬ LÝ REQUEST

### 2.1 Request trang công khai (USER)

```
1. User gõ URL vào browser
   ↓
2. Web Server nhận request → chuyển đến Laravel
   ↓
3. routes/web.php khớp URL với Route
   ↓
4. Middleware kiểm tra (không cần đăng nhập cho trang public)
   ↓
5. Controller xử lý:
   - Gọi Model để lấy dữ liệu từ MySQL
   - Xử lý dữ liệu nếu cần
   ↓
6. Controller truyền dữ liệu vào Blade Template
   ↓
7. Blade render thành HTML
   ↓
8. Response HTML trả về browser
   ↓
9. Browser hiển thị trang web
```

### 2.2 Request trang Admin (ADMIN)

```
1. Admin truy cập /admin
   ↓
2. Filament kiểm tra đăng nhập
   - Chưa đăng nhập → redirect /admin/login
   - Đã đăng nhập → tiếp tục
   ↓
3. Kiểm tra role = 'admin'
   - Không phải admin → 403 Forbidden
   - Là admin → tiếp tục
   ↓
4. Filament Resource xử lý CRUD
   ↓
5. Thao tác với database qua Eloquent Model
   ↓
6. Trả về giao diện Filament (Livewire)
```

### 2.3 Luồng Submit Form Tư vấn

```
1. User điền form và submit
   ↓
2. POST request đến /lien-he
   ↓
3. Middleware CSRF kiểm tra token
   ↓
4. ContactController@store xử lý:
   - Validate dữ liệu (họ tên, số điện thoại...)
   - Chống spam (rate limiting)
   - Lưu vào bảng consultation_requests
   ↓
5. Flash message thành công
   ↓
6. Redirect về trang liên hệ với thông báo
```

---

## 3. CẤU TRÚC THƯ MỤC DỰ ÁN

```
thanh-do-it/                          ← Thư mục gốc dự án Laravel
│
├── app/                              ← Mã nguồn PHP chính
│   ├── Filament/                     ← Tất cả code liên quan Filament CMS
│   │   └── Resources/                ← Mỗi Resource = 1 module CMS
│   │       ├── PostResource.php
│   │       ├── LecturerResource.php
│   │       ├── StudentProjectResource.php
│   │       └── ... (12 resources)
│   │
│   ├── Http/
│   │   ├── Controllers/              ← Xử lý request trang public
│   │   │   ├── HomeController.php
│   │   │   ├── PostController.php
│   │   │   ├── LecturerController.php
│   │   │   ├── StudentProjectController.php
│   │   │   ├── ResearchController.php
│   │   │   ├── PartnerController.php
│   │   │   ├── ResourceController.php
│   │   │   └── ContactController.php
│   │   │
│   │   ├── Middleware/
│   │   │   └── EnsureUserIsAdmin.php ← Chặn USER truy cập /admin
│   │   │
│   │   └── Requests/                 ← Form Request Validation
│   │       └── ConsultationRequest.php
│   │
│   └── Models/                       ← Eloquent Models
│       ├── User.php
│       ├── Category.php
│       ├── Post.php
│       ├── Event.php
│       ├── Lecturer.php
│       ├── StudentProject.php
│       ├── ResearchProject.php
│       ├── Partner.php
│       ├── Resource.php
│       ├── ConsultationRequest.php
│       ├── Media.php
│       └── SiteSetting.php
│
├── database/
│   ├── migrations/                   ← Script tạo bảng database
│   │   ├── 2024_01_01_create_users_table.php
│   │   ├── 2024_01_02_create_categories_table.php
│   │   ├── 2024_01_03_create_posts_table.php
│   │   └── ... (1 file/bảng)
│   │
│   ├── seeders/                      ← Dữ liệu mẫu ban đầu
│   │   ├── DatabaseSeeder.php
│   │   ├── AdminUserSeeder.php       ← Tạo tài khoản ADMIN
│   │   └── DemoDataSeeder.php        ← Dữ liệu demo (đánh dấu rõ ràng)
│   │
│   └── factories/                    ← Tạo dữ liệu giả để test
│
├── resources/
│   ├── css/
│   │   └── app.css                   ← CSS tùy chỉnh + Tailwind
│   │
│   ├── js/
│   │   └── app.js                    ← Alpine.js và JS tùy chỉnh
│   │
│   └── views/                        ← Blade Templates
│       ├── layouts/
│       │   ├── app.blade.php         ← Layout chính (header + footer)
│       │   └── error.blade.php       ← Layout trang lỗi
│       │
│       ├── components/               ← Component tái sử dụng
│       │   ├── header.blade.php
│       │   ├── footer.blade.php
│       │   ├── post-card.blade.php
│       │   ├── lecturer-card.blade.php
│       │   ├── project-card.blade.php
│       │   └── consultation-form.blade.php
│       │
│       └── pages/                    ← Các trang nội dung
│           ├── home/
│           │   └── index.blade.php
│           ├── about/
│           │   └── index.blade.php
│           ├── curriculum/
│           │   └── index.blade.php
│           ├── posts/
│           │   ├── index.blade.php
│           │   └── show.blade.php
│           ├── lecturers/
│           │   ├── index.blade.php
│           │   └── show.blade.php
│           ├── student-projects/
│           │   ├── index.blade.php
│           │   └── show.blade.php
│           ├── research/
│           │   ├── index.blade.php
│           │   └── show.blade.php
│           ├── partners/
│           │   ├── index.blade.php
│           │   └── show.blade.php
│           ├── resources-page/
│           │   └── index.blade.php
│           └── contact/
│               └── index.blade.php
│
├── routes/
│   └── web.php                       ← Định nghĩa toàn bộ URL công khai
│
├── public/                           ← Thư mục web root (Apache/Nginx trỏ vào đây)
│   ├── index.php                     ← Entry point Laravel
│   ├── storage/                      ← Symlink đến storage/app/public
│   └── assets/                       ← CSS, JS đã build
│
├── storage/
│   └── app/
│       └── public/                   ← File upload thực tế (ảnh, tài liệu)
│           ├── posts/
│           ├── lecturers/
│           ├── projects/
│           └── resources/
│
├── config/
│   ├── app.php                       ← Cấu hình ứng dụng
│   ├── database.php                  ← Cấu hình database
│   └── filesystems.php               ← Cấu hình storage
│
├── .env                              ← Biến môi trường (KHÔNG commit git)
├── .env.example                      ← Mẫu .env (commit git)
├── composer.json                     ← Khai báo package PHP
├── package.json                      ← Khai báo package Node.js
└── vite.config.js                    ← Cấu hình build frontend
```

---

## 4. PHÂN QUYỀN HỆ THỐNG

### 4.1 Hai vai trò

```
┌─────────────────────────────────────────┐
│              NGƯỜI DÙNG                 │
│                                         │
│  ┌─────────────┐    ┌─────────────────┐ │
│  │    ADMIN    │    │      USER       │ │
│  │  role=admin │    │   role=user     │ │
│  └──────┬──────┘    └────────┬────────┘ │
│         │                   │          │
│    /admin/*              / (public)    │
│    Dashboard             Trang chủ     │
│    Quản lý nội dung      Tin tức       │
│    Quản lý tài khoản     Giảng viên    │
│    Thống kê              Dự án         │
│                          Form tư vấn   │
└─────────────────────────────────────────┘
```

### 4.2 Cơ chế bảo vệ

**Lớp 1 – Middleware (Backend):**
```php
// Mọi route /admin/* đều qua middleware này
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // ...
});

// Middleware EnsureUserIsAdmin
if (auth()->user()->role !== 'admin') {
    abort(403, 'Bạn không có quyền truy cập trang này.');
}
```

**Lớp 2 – Filament Panel Policy:**
```php
// FilamentServiceProvider
public function isSuperAdmin(): bool
{
    return $this->role === 'admin';
}
```

**Lớp 3 – Column `role` trong bảng `users`:**
```
users.role = 'admin' | 'user'
```

> ⚠️ **Quan trọng:** Kiểm tra quyền ở server-side (PHP), không chỉ ẩn/hiện nút trên giao diện.

---

## 5. CHIẾN LƯỢC LƯU TRỮ FILE

### 5.1 Cấu trúc thư mục storage

```
storage/app/public/
├── avatars/          ← Ảnh giảng viên
│   └── {uuid}.jpg
├── posts/            ← Ảnh thumbnail bài viết
│   └── {uuid}.jpg
├── projects/         ← Ảnh dự án sinh viên
│   └── {uuid}.jpg
├── research/         ← Ảnh nghiên cứu
│   └── {uuid}.jpg
├── partners/         ← Logo doanh nghiệp
│   └── {uuid}.jpg
├── resources/        ← File tài liệu (PDF, ZIP...)
│   └── {uuid}.pdf
└── gallery/          ← Thư viện ảnh chung
    └── {uuid}.jpg
```

### 5.2 Quy tắc upload file

| Loại file | Định dạng cho phép | Dung lượng tối đa |
|-----------|-------------------|-------------------|
| Ảnh | jpg, jpeg, png, webp | 5 MB |
| Logo | jpg, png, svg | 2 MB |
| Tài liệu | pdf, doc, docx, zip | 20 MB |
| Video | Không upload – nhúng YouTube | - |

### 5.3 Tạo public symlink

```bash
# Lệnh tạo symlink để ảnh upload có thể truy cập qua URL
php artisan storage:link
# Kết quả: public/storage → storage/app/public
# URL ảnh: https://website.com/storage/posts/uuid.jpg
```

---

## 6. CHIẾN LƯỢC SEO

### 6.1 Cấu trúc meta tags

```html
<!-- Mỗi trang Blade đều có -->
<title>{{ $title ?? 'THANH DO IT' }} – Ngành CNTT Đại học Thành Đô</title>
<meta name="description" content="{{ $description ?? 'Default description' }}">

<!-- Open Graph (chia sẻ Facebook) -->
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
```

### 6.2 URL thân thiện

```
✅ Tốt:  /tin-tuc/hoi-thao-ai-2024
❌ Xấu:  /posts?id=42
❌ Xấu:  /tin-tuc/H%E1%BB%99i_th%E1%BA%A3o_AI
```

### 6.3 Sitemap tự động

Package `spatie/laravel-sitemap` tự động tạo `/sitemap.xml` với tất cả URL công khai.

---

## 7. BẢO MẬT

### 7.1 Các biện pháp bảo mật chính

| Mối đe dọa | Biện pháp | Cách thực hiện |
|-----------|-----------|----------------|
| SQL Injection | Eloquent ORM | Không viết SQL thô |
| CSRF | Laravel CSRF | @csrf trong mọi form |
| XSS | Blade escaping | {{ }} thay vì {!! !!} |
| File upload độc hại | Validate MIME type | Storage + Validator |
| Spam form | Rate limiting | throttle middleware |
| Brute force login | Throttling | Laravel Rate Limiting |
| Thông tin nhạy cảm | .env file | Không hardcode |

### 7.2 Cấu hình .env quan trọng

```env
# KHÔNG để lộ file này
APP_ENV=production      # hoặc local khi dev
APP_DEBUG=false         # Luôn false khi production
APP_KEY=                # Tạo bằng: php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=thanh_do_it
DB_USERNAME=...
DB_PASSWORD=...         # Mật khẩu mạnh

FILAMENT_ADMIN_EMAIL=   # Email đăng nhập admin
```

---

## 8. HIỆU NĂNG

### 8.1 Các tối ưu sẽ áp dụng

| Kỹ thuật | Mô tả |
|----------|-------|
| Eager Loading | `->with(['category', 'author'])` tránh N+1 query |
| Cache | Cache trang chủ 5 phút để giảm DB query |
| Lazy Loading ảnh | `loading="lazy"` cho img tag |
| Paginate | Phân trang bài viết, không load tất cả |
| Vite Asset Bundling | Nén CSS/JS khi build production |
| Image Optimization | Giới hạn kích thước ảnh upload |

### 8.2 Query tối ưu

```php
// ❌ Không tốt – N+1 problem
$posts = Post::all();
foreach ($posts as $post) {
    echo $post->category->name; // Mỗi vòng = 1 query!
}

// ✅ Tốt – Eager loading
$posts = Post::with('category')->paginate(10);
foreach ($posts as $post) {
    echo $post->category->name; // Chỉ 2 queries tổng
}
```

---

*Tài liệu này cần được xác nhận bởi chủ dự án trước khi triển khai.*
