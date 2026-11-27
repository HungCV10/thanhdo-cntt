# DEVELOPMENT ROADMAP – THANH DO IT
## Lộ trình phát triển chi tiết

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Trạng thái:** Bản thảo – Chờ xác nhận

---

## 1. TỔNG QUAN LỘ TRÌNH

```
GIAI ĐOẠN 1    GIAI ĐOẠN 2    GIAI ĐOẠN 3    GIAI ĐOẠN 4    GIAI ĐOẠN 5    GIAI ĐOẠN 6
  Phân tích  →   Khởi tạo   →   Frontend   →     CMS       →  Hoàn thiện  →  Triển khai
  & Thiết kế     Môi trường     Công khai       Quản trị       Bảo mật       Production
  
  ✅ XONG        ✅ XONG        ✅ XONG        ✅ XONG        ✅ XONG        ⬜ Sẵn sàng
```

---

## 2. GIAI ĐOẠN 1 – PHÂN TÍCH & THIẾT KẾ ✅

**Trạng thái:** Hoàn thành  
**Mục tiêu:** Tạo đầy đủ tài liệu thiết kế làm nền tảng cho toàn bộ dự án

### Deliverables

| Tài liệu | File | Trạng thái |
|----------|------|-----------|
| Kế hoạch dự án | `docs/PROJECT_PLAN.md` | ✅ Hoàn thành |
| Kiến trúc hệ thống | `docs/SYSTEM_ARCHITECTURE.md` | ✅ Hoàn thành |
| Thiết kế database | `docs/DATABASE_DESIGN.md` | ✅ Hoàn thành |
| Sitemap | `docs/SITEMAP.md` | ✅ Hoàn thành |
| Hướng dẫn UI | `docs/UI_DESIGN_GUIDE.md` | ✅ Hoàn thành |
| Lộ trình phát triển | `docs/DEVELOPMENT_ROADMAP.md` | ✅ Hoàn thành |

### Chờ xác nhận từ chủ dự án

Trước khi chuyển sang Giai đoạn 2, cần xác nhận:
- [ ] Kiến trúc tổng thể đã phù hợp chưa?
- [ ] Các trang và chức năng đã đủ chưa?
- [ ] Thiết kế database có vấn đề gì không?
- [ ] Phong cách UI có phù hợp không?
- [ ] Các câu hỏi mở trong DATABASE_DESIGN.md đã được trả lời chưa?

---

## 3. GIAI ĐOẠN 2 – KHỞI TẠO MÔI TRƯỜNG ⬜

**Trạng thái:** Chờ xác nhận Giai đoạn 1  
**Thời gian ước tính:** 1–2 buổi  
**Mục tiêu:** Cài đặt Laravel + Filament, kết nối database, có admin panel hoạt động

### 3.1 Yêu cầu môi trường

Trước khi bắt đầu, cần kiểm tra máy tính đã cài:

| Phần mềm | Phiên bản yêu cầu | Lệnh kiểm tra |
|----------|-------------------|---------------|
| PHP | 8.2 trở lên | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL | 8.0 trở lên | `mysql --version` |
| Node.js | 20.x LTS | `node -v` |
| NPM | 10.x | `npm -v` |
| Git | 2.x | `git --version` |

> **Khuyến nghị:** Cài **Laragon** (Windows) – bao gồm PHP, MySQL, Apache trong 1 gói, dễ quản lý.  
> Tải tại: https://laragon.org/

### 3.2 Các bước thực hiện

```
Bước 1: Kiểm tra PHP và Composer
Bước 2: Tạo project Laravel 11
Bước 3: Cấu hình file .env (database, app key)
Bước 4: Tạo database MySQL
Bước 5: Cài đặt Filament 3
Bước 6: Tạo FilamentUser cho Model User
Bước 7: Chạy migration tạo bảng users
Bước 8: Tạo tài khoản ADMIN bằng seeder
Bước 9: Cài Tailwind CSS + Vite
Bước 10: Chạy npm run dev + php artisan serve
Bước 11: Truy cập /admin → đăng nhập kiểm tra
```

### 3.3 Lệnh cài đặt (sẽ hướng dẫn chi tiết ở Giai đoạn 2)

```bash
# Tạo project Laravel
composer create-project laravel/laravel thanh-do-it

# Cài Filament
composer require filament/filament:"^3.2"
php artisan filament:install --panels

# Cài Tailwind CSS
npm install
npm run dev
```

### 3.4 Kiểm tra kết quả Giai đoạn 2

- [ ] `http://localhost:8000` → trang chào Laravel
- [ ] `http://localhost:8000/admin` → trang đăng nhập Filament
- [ ] Đăng nhập ADMIN thành công → vào Dashboard
- [ ] Không lỗi đỏ, không lỗi database

---

## 4. GIAI ĐOẠN 3 – GIAO DIỆN CÔNG KHAI ⬜

**Trạng thái:** Chờ hoàn thành Giai đoạn 2  
**Thời gian ước tính:** 3–5 buổi  
**Mục tiêu:** Xây dựng toàn bộ 10 trang frontend, responsive

### 4.1 Thứ tự thực hiện

```
Bước 1: Tạo Layout chính (app.blade.php)
         ├── Header + Navigation
         └── Footer

Bước 2: Tạo component tái sử dụng
         ├── post-card.blade.php
         ├── lecturer-card.blade.php
         └── project-card.blade.php

Bước 3: Tạo Routes trong routes/web.php

Bước 4: Tạo Controllers (trả về view tạm)

Bước 5: Tạo Migrations (14 bảng theo thứ tự)

Bước 6: Tạo Models + Relationships

Bước 7: Tạo Seeders (dữ liệu demo)

Bước 8: Build từng trang Blade
         ├── Trang chủ (index.blade.php)       ← Phức tạp nhất
         ├── Giới thiệu ngành
         ├── Chương trình đào tạo
         ├── Tin tức (danh sách + chi tiết)
         ├── Giảng viên (danh sách + chi tiết)
         ├── Dự án sinh viên (danh sách + chi tiết)
         ├── Nghiên cứu khoa học
         ├── Doanh nghiệp & Việc làm
         ├── Thư viện tài nguyên
         └── Liên hệ & Tư vấn

Bước 9: Kiểm tra Responsive (mobile, tablet, desktop)

Bước 10: Tối ưu hình ảnh, lazy loading
```

### 4.2 Migration theo thứ tự

```bash
# Chạy tất cả migration
php artisan migrate

# Chạy seeder dữ liệu demo
php artisan db:seed

# Reset và chạy lại (khi đang phát triển)
php artisan migrate:fresh --seed
```

### 4.3 Kiểm tra kết quả Giai đoạn 3

- [ ] Trang chủ hiển thị đầy đủ 11 sections
- [ ] Menu điều hướng hoạt động đúng
- [ ] Responsive trên mobile (Chrome DevTools)
- [ ] Trang tin tức phân trang hoạt động
- [ ] Trang chi tiết bài viết hiển thị đúng
- [ ] Form tư vấn hiển thị (chưa cần submit được)
- [ ] Không lỗi Blade, không lỗi 500

---

## 5. GIAI ĐOẠN 4 – HỆ THỐNG CMS ⬜

**Trạng thái:** Chờ hoàn thành Giai đoạn 3  
**Thời gian ước tính:** 4–6 buổi  
**Mục tiêu:** Xây dựng 12 module quản trị Filament hoạt động đầy đủ

### 5.1 Danh sách Filament Resources

| Resource | File | Chức năng |
|----------|------|-----------|
| `PostResource` | CRUD bài viết | Tạo/sửa/xóa bài viết, upload ảnh, rich text |
| `CategoryResource` | CRUD danh mục | Quản lý danh mục tin tức |
| `EventResource` | CRUD sự kiện | Quản lý sự kiện, thời gian, địa điểm |
| `LecturerResource` | CRUD giảng viên | Upload avatar, thông tin học vị |
| `StudentProjectResource` | CRUD dự án SV | Upload ảnh, link video, GitHub |
| `ResearchProjectResource` | CRUD nghiên cứu | Bài báo, đề tài |
| `PartnerResource` | CRUD đối tác | Upload logo, thông tin doanh nghiệp |
| `ResourceLibraryResource` | CRUD tài liệu | Upload file, phân loại |
| `MediaResource` | Thư viện ảnh | Upload và quản lý ảnh |
| `ConsultationRequestResource` | Đăng ký tư vấn | Xem + cập nhật trạng thái |
| `UserResource` | Quản lý ADMIN | Tạo/sửa/khóa tài khoản admin |
| `SiteSettingResource` | Cài đặt website | Cập nhật nội dung tĩnh |

### 5.2 Thứ tự build Filament Resources

```
Bước 1:  CategoryResource       ← Đơn giản nhất, không phụ thuộc
Bước 2:  PostResource           ← Phức tạp, cần Rich Text + Image Upload
Bước 3:  EventResource
Bước 4:  LecturerResource
Bước 5:  StudentProjectResource
Bước 6:  ResearchProjectResource
Bước 7:  PartnerResource
Bước 8:  ResourceLibraryResource
Bước 9:  MediaResource
Bước 10: ConsultationRequestResource  ← Chỉ View + Update status
Bước 11: UserResource           ← Nhạy cảm, kiểm tra kỹ
Bước 12: Dashboard Widgets      ← Thống kê tổng hợp
```

### 5.3 Lệnh tạo Filament Resource

```bash
# Tạo Resource với form + table
php artisan make:filament-resource Post --generate

# Tạo Widget dashboard
php artisan make:filament-widget StatsOverview --stats-overview
```

### 5.4 Packages bổ sung cho Filament

```bash
# Rich Text Editor (TipTap)
composer require awcodes/filament-tiptap-editor

# Image Upload + Preview
# Đã tích hợp sẵn trong Filament

# SEO Fields
# Dùng custom fields trong PostResource
```

### 5.5 Kiểm tra kết quả Giai đoạn 4

- [ ] Dashboard hiển thị 5 thống kê chính
- [ ] Tạo bài viết với ảnh, nội dung rich text → hiển thị trên frontend
- [ ] Upload ảnh giảng viên → hiển thị trên trang giảng viên
- [ ] Thêm dự án sinh viên → hiển thị trên trang dự án
- [ ] Xem và cập nhật trạng thái đăng ký tư vấn
- [ ] Tạo tài khoản ADMIN mới → đăng nhập được
- [ ] USER thường truy cập /admin → bị chặn (403)

---

## 6. GIAI ĐOẠN 5 – HOÀN THIỆN & BẢO MẬT ⬜

**Trạng thái:** Chờ hoàn thành Giai đoạn 4  
**Thời gian ước tính:** 2–3 buổi  
**Mục tiêu:** SEO, bảo mật, form validation, kiểm thử toàn bộ

### 6.1 SEO

```bash
# Cài package sitemap
composer require spatie/laravel-sitemap

# Cài package SEO
composer require artesaos/seotools
```

**Checklist SEO:**
- [ ] Meta title cho mọi trang
- [ ] Meta description cho mọi trang
- [ ] Open Graph tags (chia sẻ Facebook)
- [ ] Sitemap.xml tự động
- [ ] Robots.txt
- [ ] Canonical URL
- [ ] Structured Data cho bài viết

### 6.2 Bảo mật

**Checklist bảo mật:**
- [ ] @csrf trong mọi form POST
- [ ] Rate limiting cho form tư vấn (5 lần/phút/IP)
- [ ] Validate MIME type khi upload file
- [ ] Giới hạn dung lượng file upload
- [ ] Chống XSS: dùng `{{ }}` không dùng `{!! !!}` với input user
- [ ] Chặn USER truy cập /admin (middleware kiểm tra role)
- [ ] APP_DEBUG=false khi production
- [ ] Không để lộ thông tin .env
- [ ] Bảo vệ thư mục storage

### 6.3 Performance

**Checklist hiệu năng:**
- [ ] Eager loading quan hệ (tránh N+1 query)
- [ ] Phân trang bài viết (paginate)
- [ ] Cache trang chủ (5 phút)
- [ ] Lazy loading ảnh (`loading="lazy"`)
- [ ] `npm run build` nén CSS/JS cho production
- [ ] Tối ưu kích thước ảnh

### 6.4 Form Validation

**Các form cần validate:**
```
Form tư vấn tuyển sinh:
  - Họ tên: required, min:2, max:255
  - SĐT: required, regex Việt Nam (09x, 03x, ...)
  - Email: nullable, email
  - Trường THPT: nullable, max:255

Form đăng nhập admin:
  - Email: required, email
  - Password: required, min:8
```

### 6.5 Kiểm thử tổng thể

**Checklist kiểm thử:**
- [ ] Tất cả trang load không lỗi
- [ ] Form tư vấn gửi và lưu dữ liệu
- [ ] Admin CRUD đầy đủ 12 module
- [ ] Upload ảnh hoạt động
- [ ] Responsive trên: iPhone 12, iPad, Desktop 1920px
- [ ] Phân quyền: USER không vào được /admin
- [ ] Sitemap.xml trả về đúng
- [ ] Robots.txt đúng cấu hình
- [ ] 404 page hiển thị đúng
- [ ] Không lỗi JavaScript console

---

## 7. GIAI ĐOẠN 6 – TRIỂN KHAI PRODUCTION ⬜

**Trạng thái:** Chờ hoàn thành Giai đoạn 5  
**Thời gian ước tính:** 1–2 buổi  
**Mục tiêu:** Đưa website lên hosting, chạy production

### 7.1 Yêu cầu hosting

| Yêu cầu | Tối thiểu | Khuyến nghị |
|---------|-----------|-------------|
| PHP | 8.2 | 8.3 |
| MySQL | 8.0 | 8.0 |
| RAM | 512 MB | 1 GB |
| Dung lượng | 5 GB | 10 GB |
| SSL | Miễn phí (Let's Encrypt) | Miễn phí |
| SSH Access | Có | Có |

**Hosting khuyến nghị:**
- **Shared Hosting:** Hostinger, NameCheap (PHP 8.2+)
- **VPS:** DigitalOcean, Vultr, Linode (tự quản lý)
- **Server trường:** Nếu trường có server riêng

### 7.2 Các bước triển khai

```
Bước 1:  Thuê hosting/server + domain/subdomain
Bước 2:  Cài PHP 8.2+, MySQL, Composer trên server
Bước 3:  Upload source code (Git pull hoặc FTP)
Bước 4:  Tạo file .env production (không copy từ local)
Bước 5:  Cài packages: composer install --no-dev --optimize-autoloader
Bước 6:  Build assets: npm run build
Bước 7:  Tạo database MySQL production
Bước 8:  Chạy migration: php artisan migrate --force
Bước 9:  Tạo tài khoản ADMIN production
Bước 10: Cấu hình web server (Apache .htaccess hoặc Nginx)
Bước 11: Tạo symlink storage: php artisan storage:link
Bước 12: Cấu hình SSL HTTPS
Bước 13: Optimize Laravel: php artisan optimize
Bước 14: Kiểm tra website production
Bước 15: Cấu hình backup database tự động
```

### 7.3 Lệnh tối ưu production

```bash
# Tối ưu cho production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Nếu cần reset cache
php artisan optimize:clear
```

### 7.4 Checklist trước go-live

- [ ] APP_ENV=production
- [ ] APP_DEBUG=false
- [ ] APP_KEY đã generate (không dùng key local)
- [ ] SSL HTTPS hoạt động
- [ ] Redirect HTTP → HTTPS
- [ ] Mật khẩu ADMIN mạnh (không dùng password đơn giản)
- [ ] Backup database đầu tiên
- [ ] Sitemap gửi lên Google Search Console
- [ ] Test toàn bộ chức năng trên domain thực

### 7.5 Hướng dẫn sử dụng CMS cho ADMIN

Sau khi triển khai, cần tạo tài liệu hướng dẫn:
- Cách đăng nhập /admin
- Cách viết và đăng bài viết
- Cách upload ảnh
- Cách xem đăng ký tư vấn
- Cách thêm giảng viên, dự án
- Cách thay đổi thông tin liên hệ

---

## 8. TIMELINE ƯỚC TÍNH

> **Lưu ý:** Timeline phụ thuộc vào thời gian học và thực hành của giảng viên.

| Giai đoạn | Nội dung | Thời gian ước tính |
|-----------|----------|-------------------|
| 1 | Phân tích & Thiết kế | ✅ Hoàn thành |
| 2 | Khởi tạo môi trường | 1–2 buổi (2–4 giờ) |
| 3 | Giao diện công khai | 3–5 buổi (6–10 giờ) |
| 4 | Hệ thống CMS | 4–6 buổi (8–12 giờ) |
| 5 | Hoàn thiện & Bảo mật | 2–3 buổi (4–6 giờ) |
| 6 | Triển khai Production | 1–2 buổi (2–4 giờ) |
| **Tổng** | | **11–18 buổi** |

---

## 9. NGUYÊN TẮC KHI LÀM VIỆC VỚI ANTIGRAVITY

Để sử dụng Antigravity hiệu quả trong quá trình phát triển:

### Cách đặt câu hỏi hiệu quả

```
✅ Tốt: "Tôi muốn tạo file migration cho bảng posts. 
         Hãy viết code và giải thích từng dòng."

✅ Tốt: "Tôi gặp lỗi này khi chạy php artisan migrate:
         [paste nội dung lỗi]. Nguyên nhân là gì?"

✅ Tốt: "Hãy tạo PostResource cho Filament với các 
         trường: title, content, thumbnail, category_id, 
         status. Giải thích cấu trúc file."

❌ Tránh: "Làm cho tôi toàn bộ website."
❌ Tránh: "Tại sao không chạy được?" (không có thông tin lỗi)
```

### Quy trình phát triển từng bước

```
1. Antigravity giải thích → Bạn hiểu
2. Antigravity viết code → Bạn đọc
3. Bạn chạy lệnh → Xem kết quả
4. Có lỗi → Paste lỗi cho Antigravity
5. Antigravity phân tích → Hướng dẫn sửa
6. Lặp lại
```

### Backup thường xuyên

```bash
# Commit Git sau mỗi bước hoàn thành
git add .
git commit -m "Hoàn thành: [tên bước]"

# Ví dụ:
git commit -m "Hoàn thành: Layout header và footer"
git commit -m "Hoàn thành: Trang chủ"
git commit -m "Hoàn thành: PostResource CMS"
```

---

## 10. TÀI NGUYÊN HỌC TẬP

| Tài nguyên | Link | Mô tả |
|-----------|------|-------|
| Laravel Docs | https://laravel.com/docs/11.x | Tài liệu chính thức |
| Filament Docs | https://filamentphp.com/docs | Tài liệu Filament 3 |
| Tailwind Docs | https://tailwindcss.com/docs | Tài liệu Tailwind CSS |
| Alpine.js Docs | https://alpinejs.dev | Tài liệu Alpine.js |
| Laracasts | https://laracasts.com | Video học Laravel |
| YouTube: Filament | Tìm "Filament PHP tutorial" | Video thực hành |

---

*Tài liệu này là lộ trình tham khảo. Thực tế có thể điều chỉnh tùy theo tiến độ.*
