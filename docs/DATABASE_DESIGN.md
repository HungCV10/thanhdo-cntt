# DATABASE DESIGN – THANH DO IT
## Thiết kế cơ sở dữ liệu

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Trạng thái:** Bản thảo – Chờ xác nhận  
**DBMS:** MySQL 8.0+  
**Charset:** utf8mb4 (hỗ trợ tiếng Việt và emoji)

---

## 1. DANH SÁCH BẢNG

| STT | Tên bảng | Mô tả |
|-----|----------|-------|
| 1 | `users` | Tài khoản admin/user |
| 2 | `categories` | Danh mục tin tức |
| 3 | `posts` | Bài viết / Tin tức |
| 4 | `post_images` | Ảnh phụ trong bài viết |
| 5 | `events` | Sự kiện |
| 6 | `lecturers` | Giảng viên |
| 7 | `student_projects` | Dự án sinh viên |
| 8 | `research_projects` | Đề tài nghiên cứu khoa học |
| 9 | `partners` | Doanh nghiệp đối tác |
| 10 | `resources` | Tài liệu / Tài nguyên học tập |
| 11 | `consultation_requests` | Đăng ký tư vấn tuyển sinh |
| 12 | `media` | Thư viện ảnh |
| 13 | `site_settings` | Cài đặt nội dung website |
| 14 | `activity_logs` | Nhật ký hoạt động admin |

---

## 2. CHI TIẾT TỪNG BẢNG

---

### 2.1 Bảng `users` – Tài khoản người dùng

```sql
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255)    NOT NULL,
    email           VARCHAR(255)    NOT NULL UNIQUE,
    email_verified_at TIMESTAMP     NULL,
    password        VARCHAR(255)    NOT NULL,
    role            ENUM('admin','user') NOT NULL DEFAULT 'user',
    avatar          VARCHAR(255)    NULL,          -- Đường dẫn ảnh đại diện
    is_active       BOOLEAN         NOT NULL DEFAULT TRUE,  -- Khóa/mở tài khoản
    remember_token  VARCHAR(100)    NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

**Giải thích:**
- `role`: Chỉ có 2 giá trị `admin` và `user`. Đơn giản, không cần bảng roles riêng.
- `is_active`: Cho phép ADMIN khóa tài khoản mà không xóa.
- Mật khẩu luôn được hash bằng bcrypt (Laravel xử lý tự động).

**Index:**
```sql
INDEX idx_users_email (email)
INDEX idx_users_role (role)
```

**Dữ liệu seed ban đầu:**
```
Admin mặc định: admin@thanhdo.edu.vn / [mật khẩu tạo khi setup]
```

---

### 2.2 Bảng `categories` – Danh mục tin tức

```sql
CREATE TABLE categories (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,           -- Tên danh mục
    slug        VARCHAR(255) NOT NULL UNIQUE,    -- URL thân thiện
    description TEXT         NULL,              -- Mô tả danh mục
    sort_order  INT          NOT NULL DEFAULT 0, -- Thứ tự hiển thị
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL
);
```

**Dữ liệu seed:**
```
1. Tin tức học thuật       → tin-tuc-hoc-thuat
2. Sự kiện – Hoạt động    → su-kien-hoat-dong
3. Thành tích sinh viên   → thanh-tich-sinh-vien
4. Thông tin tuyển sinh   → thong-tin-tuyen-sinh
5. Thông báo              → thong-bao
```

---

### 2.3 Bảng `posts` – Bài viết / Tin tức

```sql
CREATE TABLE posts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id     BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,    -- Tác giả (admin)
    title           VARCHAR(500)    NOT NULL,
    slug            VARCHAR(500)    NOT NULL UNIQUE,
    excerpt         TEXT            NULL,         -- Tóm tắt ngắn
    content         LONGTEXT        NOT NULL,     -- Nội dung đầy đủ (HTML)
    thumbnail       VARCHAR(255)    NULL,         -- Ảnh đại diện
    status          ENUM('draft','published') NOT NULL DEFAULT 'draft',
    is_featured     BOOLEAN         NOT NULL DEFAULT FALSE,  -- Bài nổi bật
    view_count      INT             NOT NULL DEFAULT 0,
    published_at    TIMESTAMP       NULL,
    seo_title       VARCHAR(255)    NULL,
    seo_description VARCHAR(500)    NULL,
    og_image        VARCHAR(255)    NULL,         -- Ảnh Open Graph
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE RESTRICT
);
```

**Index:**
```sql
INDEX idx_posts_slug       (slug)
INDEX idx_posts_status     (status)
INDEX idx_posts_published  (published_at)
INDEX idx_posts_category   (category_id)
INDEX idx_posts_featured   (is_featured)
```

**Quan hệ:**
- `posts` **belongs to** `categories` (nhiều bài → 1 danh mục)
- `posts` **belongs to** `users` (nhiều bài → 1 tác giả)
- `posts` **has many** `post_images`

---

### 2.4 Bảng `post_images` – Ảnh phụ trong bài viết

```sql
CREATE TABLE post_images (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id     BIGINT UNSIGNED NOT NULL,
    image_path  VARCHAR(255)    NOT NULL,
    caption     VARCHAR(255)    NULL,            -- Chú thích ảnh
    sort_order  INT             NOT NULL DEFAULT 0,
    created_at  TIMESTAMP       NULL,
    updated_at  TIMESTAMP       NULL,

    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);
```

---

### 2.5 Bảng `events` – Sự kiện

```sql
CREATE TABLE events (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(500)    NOT NULL,
    slug            VARCHAR(500)    NOT NULL UNIQUE,
    description     TEXT            NULL,
    content         LONGTEXT        NULL,
    thumbnail       VARCHAR(255)    NULL,
    location        VARCHAR(255)    NULL,         -- Địa điểm tổ chức
    start_datetime  DATETIME        NOT NULL,     -- Thời gian bắt đầu
    end_datetime    DATETIME        NULL,         -- Thời gian kết thúc
    status          ENUM('upcoming','ongoing','finished') DEFAULT 'upcoming',
    registration_url VARCHAR(500)   NULL,         -- Link đăng ký (nếu có)
    is_featured     BOOLEAN         NOT NULL DEFAULT FALSE,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

---

### 2.6 Bảng `lecturers` – Đội ngũ giảng viên

```sql
CREATE TABLE lecturers (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(255)    NOT NULL,
    slug            VARCHAR(255)    NOT NULL UNIQUE,
    title           VARCHAR(100)    NULL,         -- Học hàm: GS, PGS, TS, ThS...
    position        VARCHAR(255)    NULL,         -- Chức vụ: Trưởng bộ môn...
    avatar          VARCHAR(255)    NULL,
    email           VARCHAR(255)    NULL,
    specialization  TEXT            NULL,         -- Chuyên môn giảng dạy
    research_areas  TEXT            NULL,         -- Lĩnh vực nghiên cứu
    biography       LONGTEXT        NULL,         -- Tiểu sử học thuật
    education       TEXT            NULL,         -- Học vị, trường đào tạo
    publications    TEXT            NULL,         -- Công trình nghiên cứu
    is_active       BOOLEAN         NOT NULL DEFAULT TRUE,
    sort_order      INT             NOT NULL DEFAULT 0,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

**Ví dụ dữ liệu demo (đánh dấu là DEMO):**
```
[DEMO] TS. Nguyễn Văn A – Giảng viên (tên giả định)
[DEMO] ThS. Trần Thị B – Giảng viên (tên giả định)
```

---

### 2.7 Bảng `student_projects` – Dự án sinh viên

```sql
CREATE TABLE student_projects (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lecturer_id     BIGINT UNSIGNED NULL,         -- Giảng viên hướng dẫn
    title           VARCHAR(500)    NOT NULL,
    slug            VARCHAR(500)    NOT NULL UNIQUE,
    thumbnail       VARCHAR(255)    NULL,
    problem_statement TEXT          NULL,         -- Mô tả bài toán
    solution        TEXT            NULL,         -- Giải pháp
    technologies    TEXT            NULL,         -- Công nghệ dùng (JSON hoặc text)
    team_members    TEXT            NULL,         -- Thành viên nhóm
    academic_year   VARCHAR(20)     NULL,         -- Năm học (ví dụ: 2023-2024)
    video_url       VARCHAR(500)    NULL,         -- YouTube link
    demo_url        VARCHAR(500)    NULL,         -- Link demo
    github_url      VARCHAR(500)    NULL,         -- GitHub repo
    is_featured     BOOLEAN         NOT NULL DEFAULT FALSE,
    is_public       BOOLEAN         NOT NULL DEFAULT TRUE,  -- Có công khai không
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE SET NULL
);
```

**Quan hệ:**
- `student_projects` **belongs to** `lecturers`

---

### 2.8 Bảng `research_projects` – Nghiên cứu khoa học

```sql
CREATE TABLE research_projects (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(500)    NOT NULL,
    slug            VARCHAR(500)    NOT NULL UNIQUE,
    type            ENUM('research','paper','product') DEFAULT 'research',
    description     TEXT            NULL,
    content         LONGTEXT        NULL,
    thumbnail       VARCHAR(255)    NULL,
    authors         TEXT            NULL,         -- Tác giả (có thể là giảng viên)
    year            YEAR            NULL,         -- Năm thực hiện/công bố
    publication     VARCHAR(500)    NULL,         -- Tên tạp chí/hội thảo
    doi_url         VARCHAR(500)    NULL,         -- Link DOI bài báo
    is_featured     BOOLEAN         NOT NULL DEFAULT FALSE,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

---

### 2.9 Bảng `partners` – Doanh nghiệp đối tác

```sql
CREATE TABLE partners (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255)    NOT NULL,
    slug            VARCHAR(255)    NOT NULL UNIQUE,
    logo            VARCHAR(255)    NULL,
    description     TEXT            NULL,
    website_url     VARCHAR(500)    NULL,
    cooperation     TEXT            NULL,         -- Nội dung hợp tác
    internship_info TEXT            NULL,         -- Thông tin thực tập
    is_featured     BOOLEAN         NOT NULL DEFAULT FALSE,
    sort_order      INT             NOT NULL DEFAULT 0,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

---

### 2.10 Bảng `resources` – Thư viện tài nguyên

```sql
CREATE TABLE resources (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(500)    NOT NULL,
    description     TEXT            NULL,
    type            ENUM('document','link','video','ebook') DEFAULT 'document',
    file_path       VARCHAR(255)    NULL,         -- Đường dẫn file nội bộ
    external_url    VARCHAR(500)    NULL,         -- Link ngoài (nếu là link/video)
    subject         VARCHAR(255)    NULL,         -- Môn học liên quan
    thumbnail       VARCHAR(255)    NULL,
    is_public       BOOLEAN         NOT NULL DEFAULT TRUE,
    download_count  INT             NOT NULL DEFAULT 0,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

---

### 2.11 Bảng `consultation_requests` – Đăng ký tư vấn tuyển sinh

```sql
CREATE TABLE consultation_requests (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(255)    NOT NULL,
    phone           VARCHAR(20)     NOT NULL,
    email           VARCHAR(255)    NULL,
    high_school     VARCHAR(255)    NULL,         -- Trường THPT
    grade           ENUM('10','11','12','other') NULL,  -- Lớp đang học
    topic           VARCHAR(255)    NULL,         -- Nội dung cần tư vấn
    message         TEXT            NULL,         -- Nội dung chi tiết
    status          ENUM('new','contacted','resolved') DEFAULT 'new',
    admin_note      TEXT            NULL,         -- Ghi chú xử lý của admin
    ip_address      VARCHAR(45)     NULL,         -- Chống spam
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);
```

**Index:**
```sql
INDEX idx_consultation_status (status)
INDEX idx_consultation_created (created_at)
```

---

### 2.12 Bảng `media` – Thư viện ảnh

```sql
CREATE TABLE media (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename        VARCHAR(255)    NOT NULL,
    original_name   VARCHAR(255)    NOT NULL,
    path            VARCHAR(255)    NOT NULL,
    mime_type       VARCHAR(100)    NOT NULL,
    size            INT             NOT NULL,     -- Bytes
    alt_text        VARCHAR(255)    NULL,
    uploaded_by     BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
);
```

---

### 2.13 Bảng `site_settings` – Cài đặt website

```sql
CREATE TABLE site_settings (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key         VARCHAR(255) NOT NULL UNIQUE,
    value       TEXT         NULL,
    type        VARCHAR(50)  NOT NULL DEFAULT 'text',  -- text/image/json
    group       VARCHAR(100) NULL,                     -- Nhóm cài đặt
    label       VARCHAR(255) NULL,                     -- Tên hiển thị
    created_at  TIMESTAMP    NULL,
    updated_at  TIMESTAMP    NULL
);
```

**Dữ liệu cài đặt mặc định (seed):**
```
site_name            → "THANH DO IT"
site_tagline         → "Ngành Công nghệ thông tin – Đại học Thành Đô"
site_description     → (mô tả ngắn)
contact_email        → (email)
contact_phone        → (số điện thoại)
contact_address      → (địa chỉ trường)
google_maps_embed    → (embed code bản đồ)
facebook_url         → (Facebook page)
hero_banner_title    → (tiêu đề banner trang chủ)
hero_banner_subtitle → (phụ đề banner)
```

---

### 2.14 Bảng `activity_logs` – Nhật ký hoạt động

```sql
CREATE TABLE activity_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NULL,
    action          VARCHAR(255)    NOT NULL,     -- create/update/delete/login
    model_type      VARCHAR(255)    NULL,         -- App\Models\Post
    model_id        BIGINT UNSIGNED NULL,
    description     TEXT            NULL,
    ip_address      VARCHAR(45)     NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

---

## 3. SƠ ĐỒ QUAN HỆ (ERD)

```
users ──────────────────────────────────────────────────────────
  │ id, name, email, role, is_active                           │
  │                                                            │
  ├─── [1:N] ───→ posts                                        │
  │                 │ id, title, slug, content                 │
  │                 │ category_id, user_id                     │
  │                 │                                          │
  │                 ├─── [1:N] ───→ post_images               │
  │                 │                 id, post_id, image_path  │
  │                 │                                          │
  │                 └─── [N:1] ───→ categories                │
  │                                   id, name, slug           │
  │                                                            │
  └─── [1:N] ───→ activity_logs                               │
                    id, user_id, action                        │
                                                               │
lecturers ──────────────────────────────────────────────────── │
  │ id, full_name, title, specialization                       │
  │                                                            │
  └─── [1:N] ───→ student_projects                            │
                    id, title, lecturer_id                     │
                                                               │
Bảng độc lập (không có FK phức tạp):                          │
  events               id, title, start_datetime               │
  research_projects    id, title, type                         │
  partners             id, name, logo                          │
  resources            id, title, type, file_path              │
  consultation_requests id, full_name, phone, status           │
  media                id, path, mime_type                     │
  site_settings        id, key, value                          │
```

---

## 4. MIGRATIONS THỰC HIỆN THEO THỨ TỰ

> **Lưu ý:** Migration phải tạo theo thứ tự phụ thuộc (bảng cha trước, bảng con sau)

```
1.  create_users_table
2.  create_categories_table
3.  create_posts_table               ← phụ thuộc: users, categories
4.  create_post_images_table         ← phụ thuộc: posts
5.  create_events_table
6.  create_lecturers_table
7.  create_student_projects_table    ← phụ thuộc: lecturers
8.  create_research_projects_table
9.  create_partners_table
10. create_resources_table
11. create_consultation_requests_table
12. create_media_table               ← phụ thuộc: users
13. create_site_settings_table
14. create_activity_logs_table       ← phụ thuộc: users
```

---

## 5. SEEDERS

```
DatabaseSeeder.php
├── AdminUserSeeder         ← Tài khoản ADMIN đầu tiên
├── CategorySeeder          ← 5 danh mục tin tức
├── SiteSettingSeeder       ← Cài đặt website mặc định
└── DemoDataSeeder          ← Dữ liệu demo (đánh dấu [DEMO])
    ├── Bài viết demo
    ├── Giảng viên demo
    ├── Dự án sinh viên demo
    └── Doanh nghiệp demo
```

> ⚠️ **Lưu ý:** Toàn bộ dữ liệu từ DemoDataSeeder là **dữ liệu giả định để minh họa**. Phải thay thế bằng thông tin thực trước khi triển khai production.

---

## 6. CÁC VẤN ĐỀ CẦN XÁC NHẬN

> [!IMPORTANT]
> Các câu hỏi dưới đây cần chủ dự án xác nhận trước khi tạo migration.

1. **Bảng `posts`** – Có cần **nhiều tác giả** (author) cho một bài viết không, hay chỉ cần 1 người?
2. **Bảng `lecturers`** – Có cần liên kết giảng viên với tài khoản `users` không (để giảng viên tự cập nhật thông tin)?
3. **Bảng `resources`** – Tài liệu có cần phân quyền (một số chỉ dành cho sinh viên đã đăng nhập) không?
4. **Bảng `student_projects`** – Trường `technologies` nên lưu dạng JSON array hay plain text? (JSON sẽ hỗ trợ filter tốt hơn)
5. **Tags/hashtag** – Có cần chức năng gắn tag cho bài viết không?

---

*Tài liệu này cần được xác nhận bởi chủ dự án trước khi triển khai.*
