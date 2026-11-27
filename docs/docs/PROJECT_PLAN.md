# PROJECT PLAN – THANH DO IT
## Cổng thông tin Công nghệ thông tin – Trường Đại học Thành Đô

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Tác giả:** Nhóm phát triển  
**Trạng thái:** Bản thảo – Chờ xác nhận

---

## 1. TỔNG QUAN DỰ ÁN

### 1.1 Giới thiệu

THANH DO IT là website truyền thông chuyên nghiệp dành riêng cho ngành Công nghệ thông tin (CNTT), Trường Đại học Thành Đô. Website đóng vai trò là cổng thông tin chính thức, phục vụ đa dạng đối tượng: học sinh THPT, phụ huynh, sinh viên, cựu sinh viên, giảng viên và doanh nghiệp đối tác.

### 1.2 Vấn đề cần giải quyết

| STT | Vấn đề hiện tại | Giải pháp |
|-----|-----------------|-----------|
| 1 | Chưa có kênh truyền thông chuyên biệt cho ngành CNTT | Xây dựng website độc lập, chuyên nghiệp |
| 2 | Khó quảng bá sản phẩm/dự án của sinh viên | Chuyên mục "Sinh viên & Dự án" |
| 3 | Thông tin tuyển sinh rải rác | Trang tuyển sinh tập trung với form tư vấn |
| 4 | Quản lý nội dung phụ thuộc kỹ thuật | Hệ thống CMS (Filament) dễ dùng |
| 5 | Thiếu kênh kết nối doanh nghiệp | Chuyên mục đối tác và cơ hội việc làm |

### 1.3 Mục tiêu dự án

**Mục tiêu chính:**
- Xây dựng website CNTT hiện đại, chuyên nghiệp, dễ sử dụng
- Hệ thống CMS cho phép ADMIN tự cập nhật nội dung không cần lập trình
- Thu hút học sinh THPT đăng ký tư vấn tuyển sinh
- Quảng bá năng lực đào tạo và nghiên cứu của ngành CNTT

**Chỉ số thành công:**
- Website hoạt động ổn định, responsive trên mọi thiết bị
- ADMIN có thể quản lý toàn bộ nội dung qua CMS
- Thời gian tải trang < 3 giây
- Form tư vấn hoạt động và lưu dữ liệu chính xác

---

## 2. PHẠM VI DỰ ÁN

### 2.1 Trong phạm vi (In Scope)

**Giao diện công khai:**
- [x] Trang chủ
- [x] Giới thiệu ngành CNTT
- [x] Chương trình đào tạo
- [x] Tin tức & Sự kiện
- [x] Đội ngũ giảng viên
- [x] Sinh viên & Dự án
- [x] Nghiên cứu khoa học
- [x] Doanh nghiệp & Việc làm
- [x] Thư viện tài nguyên
- [x] Liên hệ & Tư vấn tuyển sinh

**Hệ thống quản trị (CMS):**
- [x] Dashboard thống kê
- [x] Quản lý bài viết & danh mục
- [x] Quản lý sự kiện
- [x] Quản lý giảng viên
- [x] Quản lý dự án sinh viên
- [x] Quản lý nghiên cứu khoa học
- [x] Quản lý doanh nghiệp đối tác
- [x] Quản lý tài liệu & thư viện ảnh
- [x] Quản lý đăng ký tư vấn
- [x] Quản lý tài khoản ADMIN

### 2.2 Ngoài phạm vi (Out of Scope – Giai đoạn 1)

- [ ] Hệ thống đăng nhập cho USER thông thường
- [ ] Diễn đàn sinh viên
- [ ] Hệ thống thông báo email tự động
- [ ] Tích hợp mạng xã hội (Facebook Page, etc.)
- [ ] Mobile App
- [ ] E-learning / LMS
- [ ] Chat trực tuyến

---

## 3. ĐỐI TƯỢNG NGƯỜI DÙNG

### 3.1 Người dùng chính (Primary Users)

**ADMIN – Quản trị viên:**
- Giảng viên CNTT phụ trách website
- Nhân viên truyền thông của khoa/trường
- Quyền: Toàn quyền quản lý hệ thống

**USER – Khách truy cập:**
- **Học sinh THPT:** Tìm hiểu ngành học, đăng ký tư vấn
- **Phụ huynh:** Tìm hiểu triển vọng ngành, chương trình học
- **Sinh viên hiện tại:** Xem tài nguyên, tin tức nội bộ
- **Cựu sinh viên:** Kết nối cộng đồng
- **Doanh nghiệp:** Tìm kiếm cơ hội hợp tác, tuyển dụng
- **Giảng viên:** Xem thông tin đồng nghiệp, nghiên cứu

### 3.2 Persona đại diện

**Persona 1 – Minh (Học sinh lớp 12):**
- Đang phân vân chọn ngành học
- Muốn biết: cơ hội nghề nghiệp, môi trường học tập, học phí
- Hành vi: Dùng điện thoại, lướt mạng xã hội
- Mục tiêu: Đăng ký tư vấn tuyển sinh

**Persona 2 – Lan (Giảng viên CNTT):**
- Muốn đăng bài viết, cập nhật thông tin giảng viên
- Không có nhiều kinh nghiệm kỹ thuật
- Mục tiêu: Dùng CMS dễ dàng, không cần biết code

**Persona 3 – Công ty ABC (Doanh nghiệp):**
- Muốn tìm thực tập sinh, tuyển dụng
- Mục tiêu: Liên hệ hợp tác, đăng thông tin tuyển dụng

---

## 4. CÔNG NGHỆ SỬ DỤNG

### 4.1 Stack kỹ thuật

| Layer | Công nghệ | Phiên bản | Lý do chọn |
|-------|-----------|-----------|------------|
| **Backend** | PHP | 8.2+ | Ổn định, tương thích Laravel |
| **Framework** | Laravel | 11.x | LTS, cộng đồng lớn, dễ học |
| **CMS** | Filament | 3.x | Tương thích Laravel 11, UI đẹp |
| **Database** | MySQL | 8.0+ | Phổ biến, hiệu năng tốt |
| **Frontend** | Laravel Blade | - | Tích hợp sẵn Laravel |
| **CSS** | Tailwind CSS | 3.x | Utility-first, dễ responsive |
| **JavaScript** | Alpine.js | 3.x | Nhẹ, tích hợp tốt với Blade |
| **Storage** | Laravel Storage | - | Local/S3 linh hoạt |
| **Icons** | Font Awesome | 6.x | Phong phú, dễ dùng |
| **Auth** | Laravel Auth | - | Built-in, bảo mật tốt |

### 4.2 Môi trường phát triển

| Công cụ | Mục đích | Phiên bản |
|---------|----------|-----------|
| XAMPP / Laragon | Local server (PHP + MySQL) | Mới nhất |
| Composer | Quản lý package PHP | 2.x |
| Node.js + NPM | Build Tailwind CSS | 20.x LTS |
| VS Code | IDE | Mới nhất |
| Git | Quản lý mã nguồn | 2.x |

### 4.3 Tại sao chọn Laravel 11 + Filament 3?

```
Laravel 11  ──┐
              ├── Tương thích hoàn toàn ✅
Filament 3  ──┘

PHP 8.2+    ──┐
              ├── Yêu cầu tối thiểu ✅
Laravel 11  ──┘
```

- **Laravel 11** là phiên bản ổn định mới nhất (released 03/2024)
- **Filament 3** hỗ trợ Laravel 10+ và 11, giao diện Admin đẹp, dễ customize
- Cả hai đều có tài liệu phong phú bằng tiếng Anh và cộng đồng Việt Nam lớn

---

## 5. CÁC GIAI ĐOẠN TRIỂN KHAI

### 5.1 Tổng quan timeline

```
Giai đoạn 1: Phân tích & Thiết kế      ████░░░░░░░░  (Hiện tại)
Giai đoạn 2: Môi trường & Khởi tạo     ░░░███░░░░░░  
Giai đoạn 3: Giao diện công khai        ░░░░░░████░░  
Giai đoạn 4: Hệ thống CMS              ░░░░░░░░███░  
Giai đoạn 5: Hoàn thiện & Bảo mật      ░░░░░░░░░░██  
Giai đoạn 6: Triển khai production     ░░░░░░░░░░░█  
```

### 5.2 Chi tiết từng giai đoạn

#### Giai đoạn 1 – Phân tích & Thiết kế ✅ (Hiện tại)
**Mục tiêu:** Tạo đầy đủ tài liệu thiết kế trước khi code
**Deliverables:**
- `PROJECT_PLAN.md` ← File này
- `SYSTEM_ARCHITECTURE.md`
- `DATABASE_DESIGN.md`
- `SITEMAP.md`
- `UI_DESIGN_GUIDE.md`
- `DEVELOPMENT_ROADMAP.md`

#### Giai đoạn 2 – Môi trường & Khởi tạo
**Mục tiêu:** Cài đặt Laravel, Filament, cấu hình database
**Deliverables:**
- Project Laravel khởi chạy được
- Filament admin panel hoạt động
- Database kết nối thành công
- Tài khoản ADMIN đầu tiên

#### Giai đoạn 3 – Giao diện công khai
**Mục tiêu:** Xây dựng toàn bộ trang frontend
**Deliverables:**
- Layout chung (Header, Footer, Navigation)
- 10 trang nội dung công khai
- Responsive trên mọi thiết bị
- Dữ liệu demo từ seeder

#### Giai đoạn 4 – Hệ thống CMS
**Mục tiêu:** Xây dựng toàn bộ module quản trị Filament
**Deliverables:**
- 12 module quản trị hoạt động đầy đủ
- Dashboard thống kê
- Upload ảnh và file
- Phân quyền ADMIN/USER

#### Giai đoạn 5 – Hoàn thiện & Bảo mật
**Mục tiêu:** SEO, bảo mật, kiểm thử
**Deliverables:**
- SEO meta tags, sitemap, robots.txt
- Chống CSRF, XSS, SQL Injection
- Form validation
- Performance optimization

#### Giai đoạn 6 – Triển khai Production
**Mục tiêu:** Đưa website lên hosting thực tế
**Deliverables:**
- Website chạy trên domain thực
- SSL HTTPS
- Backup database tự động
- Hướng dẫn sử dụng CMS

---

## 6. RỦI RO VÀ GIẢI PHÁP

| Rủi ro | Mức độ | Giải pháp |
|--------|--------|-----------|
| Người dùng chưa quen Laravel | Cao | Giải thích từng bước, comment code đầy đủ |
| Phiên bản không tương thích | Trung bình | Cố định phiên bản trong composer.json |
| Mất dữ liệu khi phát triển | Trung bình | Git commit thường xuyên |
| Upload ảnh vượt dung lượng | Thấp | Giới hạn file size, nén ảnh |
| Form spam tư vấn | Trung bình | Google reCAPTCHA hoặc Honeypot |
| Hosting không hỗ trợ PHP 8.2 | Trung bình | Chọn hosting hỗ trợ PHP 8.2+ |

---

## 7. QUY ƯỚC PHÁT TRIỂN

### 7.1 Quy tắc đặt tên

```
Bảng database:   snake_case, số nhiều  (ví dụ: student_projects)
Model:           PascalCase, số ít    (ví dụ: StudentProject)
Controller:      PascalCase + Controller (ví dụ: StudentProjectController)
View:            kebab-case           (ví dụ: student-projects/index.blade.php)
Route:           kebab-case           (ví dụ: /student-projects)
Variable PHP:    camelCase            (ví dụ: $studentProject)
```

### 7.2 Cấu trúc thư mục Laravel

```
thanh-do-it/
├── app/
│   ├── Http/
│   │   ├── Controllers/      ← Controller xử lý request
│   │   └── Middleware/       ← Middleware kiểm tra quyền
│   ├── Models/               ← Eloquent Model (tương ứng bảng DB)
│   └── Filament/             ← Filament Resources (CMS)
│       └── Resources/
├── database/
│   ├── migrations/           ← Tạo/sửa cấu trúc bảng DB
│   ├── seeders/              ← Dữ liệu mẫu
│   └── factories/            ← Tạo dữ liệu giả
├── resources/
│   └── views/                ← Blade templates (giao diện)
│       ├── layouts/          ← Layout chung
│       ├── components/       ← Component tái sử dụng
│       └── pages/            ← Các trang nội dung
├── routes/
│   └── web.php               ← Định nghĩa URL
├── public/
│   └── storage/              ← Ảnh và file upload (symlink)
├── storage/
│   └── app/public/           ← Lưu trữ file upload thực tế
└── .env                      ← Cấu hình môi trường (KHÔNG commit git)
```

---

## 8. THÔNG TIN LIÊN HỆ DỰ ÁN

> ⚠️ **Lưu ý:** Thông tin dưới đây là placeholder. Vui lòng cập nhật thông tin thực tế trước khi triển khai.

| Thông tin | Giá trị |
|-----------|---------|
| Tên dự án | THANH DO IT |
| Đơn vị | Khoa/Bộ môn CNTT – Trường Đại học Thành Đô |
| Website | [Chưa xác định] |
| Email liên hệ | [Chưa xác định] |
| Điện thoại | [Chưa xác định] |
| Địa chỉ | [Chưa xác định] |

---

*Tài liệu này cần được xác nhận bởi chủ dự án trước khi chuyển sang Giai đoạn 2.*
