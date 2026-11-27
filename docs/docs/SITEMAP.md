# SITEMAP – THANH DO IT
## Cấu trúc trang và điều hướng website

**Phiên bản:** 1.0  
**Ngày:** 04/11/2026  
**Trạng thái:** Bản thảo – Chờ xác nhận

---

## 1. SƠ ĐỒ TỔNG QUAN

```
THANH DO IT (/)
│
├── 🏠 Trang chủ                              /
│
├── 📚 Giới thiệu ngành CNTT                  /gioi-thieu
│   ├── Tổng quan ngành học
│   ├── Mục tiêu đào tạo
│   ├── Định hướng đào tạo
│   ├── Điểm nổi bật
│   ├── Cơ hội nghề nghiệp
│   └── Môi trường học tập
│
├── 📋 Chương trình đào tạo                   /chuong-trinh-dao-tao
│   ├── Giới thiệu chương trình
│   ├── Các nhóm kiến thức
│   ├── Các học phần tiêu biểu
│   ├── Kỹ năng đạt được
│   └── Định hướng chuyên môn
│
├── 📰 Tin tức & Sự kiện                      /tin-tuc
│   ├── Danh sách bài viết                    /tin-tuc
│   ├── Theo danh mục                         /tin-tuc/danh-muc/{slug}
│   └── Chi tiết bài viết                     /tin-tuc/{slug}
│
├── 👨‍🏫 Đội ngũ giảng viên                    /giang-vien
│   ├── Danh sách giảng viên                  /giang-vien
│   └── Chi tiết giảng viên                   /giang-vien/{slug}
│
├── 🎓 Sinh viên & Dự án                      /du-an-sinh-vien
│   ├── Danh sách dự án                       /du-an-sinh-vien
│   └── Chi tiết dự án                        /du-an-sinh-vien/{slug}
│
├── 🔬 Nghiên cứu khoa học                    /nghien-cuu
│   ├── Danh sách nghiên cứu                  /nghien-cuu
│   └── Chi tiết nghiên cứu                   /nghien-cuu/{slug}
│
├── 🏢 Doanh nghiệp & Việc làm               /doanh-nghiep
│   ├── Giới thiệu đối tác                    /doanh-nghiep
│   └── Chi tiết đối tác                      /doanh-nghiep/{slug}
│
├── 📂 Thư viện tài nguyên                    /tai-nguyen
│   └── Danh sách tài nguyên                  /tai-nguyen
│
└── 📞 Liên hệ & Tư vấn tuyển sinh           /lien-he
    └── Form đăng ký tư vấn
```

---

## 2. CHI TIẾT TỪNG TRANG

### 2.1 Trang chủ `/`

**Mục đích:** Cổng vào chính, tổng quan toàn bộ nội dung website  
**SEO Title:** "Ngành Công nghệ thông tin – Trường Đại học Thành Đô | THANH DO IT"

**Các section trên trang chủ:**

| # | Section | Mô tả | Dữ liệu từ |
|---|---------|--------|-----------|
| 1 | Hero Banner | Slider ảnh lớn, tagline, CTA | Static/Settings |
| 2 | Tổng quan ngành | Giới thiệu ngắn về ngành CNTT | Static/Settings |
| 3 | Điểm nổi bật | 4-6 ưu điểm chương trình | Static/Settings |
| 4 | Các lĩnh vực đào tạo | Grid các chuyên ngành | Static/Settings |
| 5 | Tin tức mới nhất | 3-4 bài viết gần nhất | Bảng `posts` |
| 6 | Đội ngũ giảng viên | 4-6 giảng viên tiêu biểu | Bảng `lecturers` |
| 7 | Dự án tiêu biểu | 3-4 dự án nổi bật | Bảng `student_projects` |
| 8 | Nghiên cứu khoa học | 2-3 đề tài tiêu biểu | Bảng `research_projects` |
| 9 | Đối tác doanh nghiệp | Logo + tên doanh nghiệp | Bảng `partners` |
| 10 | Cơ hội nghề nghiệp | Thống kê, lĩnh vực nghề | Static/Settings |
| 11 | Form tư vấn tuyển sinh | Form đăng ký inline | Bảng `consultation_requests` |

---

### 2.2 Giới thiệu ngành CNTT `/gioi-thieu`

**SEO Title:** "Giới thiệu ngành Công nghệ thông tin – Đại học Thành Đô"

**Nội dung:**
- Tổng quan về ngành CNTT tại Thành Đô
- Mục tiêu đào tạo (đào tạo kỹ sư CNTT ứng dụng...)
- Định hướng: Lập trình Web, Mobile, AI/ML, An ninh mạng...
- Điểm nổi bật: Thực hành nhiều, giảng viên kinh nghiệm...
- Cơ hội nghề nghiệp: Lập trình viên, BA, DevOps...
- Môi trường học tập: Phòng lab, thiết bị...

**Nguồn dữ liệu:** Bảng `site_settings` (key-value) hoặc Blade tĩnh được ADMIN cập nhật qua CMS

---

### 2.3 Chương trình đào tạo `/chuong-trinh-dao-tao`

**SEO Title:** "Chương trình đào tạo CNTT – Đại học Thành Đô"

**Nội dung:**
- Tổng quan chương trình (số tín chỉ, năm học...)
- **Nhóm kiến thức:** Đại cương | Cơ sở ngành | Chuyên ngành | Thực tập/Đồ án
- **Học phần tiêu biểu:** Grid/accordion các môn học
- **Kỹ năng đạt được:** Lập trình, CSDL, Mạng, AI, Soft skills...
- **Định hướng chuyên môn:** Web Dev, Mobile Dev, Data, Security...

**Nguồn dữ liệu:** Nội dung tĩnh trong Blade hoặc CMS site_settings

---

### 2.4 Tin tức & Sự kiện `/tin-tuc`

**SEO Title (danh sách):** "Tin tức & Sự kiện CNTT – Đại học Thành Đô"  
**SEO Title (chi tiết):** "{Tiêu đề bài viết} – THANH DO IT"

**Danh sách tin tức (`/tin-tuc`):**
- Bài nổi bật (featured post) – hiển thị to
- Grid bài viết (3 cột desktop, 2 tablet, 1 mobile)
- Lọc theo danh mục
- Phân trang (10 bài/trang)
- Thanh tìm kiếm

**Danh mục tin tức:**
- Tin tức học thuật
- Sự kiện – Hoạt động
- Thành tích sinh viên
- Thông tin tuyển sinh
- Thông báo

**Chi tiết bài viết (`/tin-tuc/{slug}`):**
- Tiêu đề, tác giả, ngày đăng, danh mục
- Ảnh đại diện
- Nội dung đầy đủ (rich text)
- Nút chia sẻ mạng xã hội
- Bài viết liên quan (3 bài cùng danh mục)
- Điều hướng Bài trước / Bài sau

---

### 2.5 Đội ngũ giảng viên `/giang-vien`

**SEO Title:** "Đội ngũ giảng viên CNTT – Đại học Thành Đô"

**Danh sách giảng viên:**
- Grid thẻ giảng viên (3-4 cột)
- Mỗi thẻ: Ảnh, Tên, Học vị, Chuyên môn chính
- Lọc theo chuyên môn/vai trò

**Chi tiết giảng viên (`/giang-vien/{slug}`):**
- Ảnh đại diện (lớn)
- Học hàm, học vị
- Chuyên môn giảng dạy
- Lĩnh vực nghiên cứu
- Tiểu sử học thuật
- Các công trình nghiên cứu
- Email liên hệ (nếu công khai)

---

### 2.6 Sinh viên & Dự án `/du-an-sinh-vien`

**SEO Title:** "Dự án sinh viên CNTT – Đại học Thành Đô"

**Danh sách dự án:**
- Grid dự án (3 cột)
- Filter theo năm học / công nghệ
- Mỗi thẻ: Ảnh, Tên dự án, Công nghệ, Nhóm thực hiện

**Chi tiết dự án (`/du-an-sinh-vien/{slug}`):**
- Tên dự án
- Ảnh đại diện + gallery
- Mô tả bài toán
- Giải pháp
- Công nghệ sử dụng (badges)
- Thành viên thực hiện
- Giảng viên hướng dẫn
- Video giới thiệu (YouTube embed)
- Link demo / GitHub (nếu công khai)

---

### 2.7 Nghiên cứu khoa học `/nghien-cuu`

**SEO Title:** "Nghiên cứu khoa học CNTT – Đại học Thành Đô"

**Nội dung:**
- Danh sách đề tài nghiên cứu
- Bài báo khoa học đã công bố
- Hoạt động nghiên cứu giảng viên & sinh viên
- Sản phẩm nghiên cứu

---

### 2.8 Doanh nghiệp & Việc làm `/doanh-nghiep`

**SEO Title:** "Doanh nghiệp đối tác & Cơ hội việc làm – Đại học Thành Đô"

**Nội dung:**
- Grid logo doanh nghiệp đối tác
- Thông tin hoạt động hợp tác
- Cơ hội thực tập
- Vị trí tuyển dụng (nếu có)
- Chia sẻ từ cựu sinh viên

---

### 2.9 Thư viện tài nguyên `/tai-nguyen`

**SEO Title:** "Thư viện tài nguyên học tập CNTT – Đại học Thành Đô"

**Nội dung:**
- Tài liệu học tập (PDF, Word...)
- Tài nguyên lập trình (links, e-books)
- Video hướng dẫn
- Filter theo loại tài nguyên / môn học

---

### 2.10 Liên hệ & Tư vấn `/lien-he`

**SEO Title:** "Liên hệ & Đăng ký tư vấn tuyển sinh CNTT – Đại học Thành Đô"

**Nội dung:**
- Thông tin liên hệ (địa chỉ, email, điện thoại)
- Bản đồ nhúng Google Maps
- Form đăng ký tư vấn tuyển sinh

**Form đăng ký tư vấn:**
```
- Họ và tên *
- Số điện thoại *
- Email
- Trường THPT đang học
- Năm học hiện tại (lớp 10/11/12)
- Nội dung cần tư vấn (dropdown + text)
- [Nút] Gửi đăng ký
```

---

## 3. TRANG QUẢN TRỊ `/admin`

### 3.1 Cấu trúc menu Filament

```
/admin
├── 📊 Dashboard                          /admin
│
├── 📰 Nội dung
│   ├── Bài viết                          /admin/posts
│   ├── Danh mục                          /admin/categories
│   └── Sự kiện                           /admin/events
│
├── 👥 Con người
│   ├── Giảng viên                        /admin/lecturers
│   └── Dự án sinh viên                   /admin/student-projects
│
├── 🔬 Nghiên cứu                         /admin/research-projects
│
├── 🏢 Doanh nghiệp & Đối tác            /admin/partners
│
├── 📂 Tài nguyên
│   ├── Tài liệu                          /admin/resources
│   └── Thư viện ảnh                      /admin/media
│
├── 📋 Tuyển sinh
│   └── Đăng ký tư vấn                   /admin/consultation-requests
│
└── ⚙️ Cấu hình
    ├── Cài đặt website                   /admin/site-settings
    └── Tài khoản ADMIN                   /admin/users
```

---

## 4. URL ROUTING TỔNG HỢP

### Routes công khai (Public)

| URL | Tên Route | Controller@Action |
|-----|-----------|------------------|
| `/` | home | HomeController@index |
| `/gioi-thieu` | about | AboutController@index |
| `/chuong-trinh-dao-tao` | curriculum | CurriculumController@index |
| `/tin-tuc` | posts.index | PostController@index |
| `/tin-tuc/danh-muc/{slug}` | posts.category | PostController@byCategory |
| `/tin-tuc/{slug}` | posts.show | PostController@show |
| `/giang-vien` | lecturers.index | LecturerController@index |
| `/giang-vien/{slug}` | lecturers.show | LecturerController@show |
| `/du-an-sinh-vien` | projects.index | StudentProjectController@index |
| `/du-an-sinh-vien/{slug}` | projects.show | StudentProjectController@show |
| `/nghien-cuu` | research.index | ResearchController@index |
| `/nghien-cuu/{slug}` | research.show | ResearchController@show |
| `/doanh-nghiep` | partners.index | PartnerController@index |
| `/doanh-nghiep/{slug}` | partners.show | PartnerController@show |
| `/tai-nguyen` | resources.index | ResourceController@index |
| `/lien-he` | contact | ContactController@index |
| `/lien-he` (POST) | contact.store | ContactController@store |
| `/sitemap.xml` | sitemap | SitemapController@index |

### Routes quản trị (Admin – Filament xử lý tự động)

| URL Pattern | Mô tả |
|-------------|--------|
| `/admin` | Dashboard |
| `/admin/*` | Các resource Filament |
| `/admin/login` | Trang đăng nhập admin |

---

## 5. CÁC TRANG ĐẶC BIỆT

| Trang | URL | Mô tả |
|-------|-----|--------|
| 404 Not Found | Tự động | Trang không tìm thấy |
| 403 Forbidden | Tự động | Không có quyền |
| 500 Server Error | Tự động | Lỗi server |
| Maintenance | Tự động | Bảo trì |

---

## 6. SEO URL GUIDELINES

**Quy tắc URL thân thiện SEO:**
- Sử dụng chữ thường, không dấu
- Dùng dấu gạch ngang `-` thay khoảng trắng
- Không dùng ký tự đặc biệt
- Giữ URL ngắn gọn, có nghĩa
- Slug được tạo tự động từ tiêu đề (Filament hỗ trợ)

**Ví dụ slug:**
```
"Hội thảo Trí tuệ nhân tạo 2024" → hoi-thao-tri-tue-nhan-tao-2024
"TS. Nguyễn Văn A"              → ts-nguyen-van-a
"Dự án Quản lý thư viện"        → du-an-quan-ly-thu-vien
```

---

*Tài liệu này cần được xác nhận bởi chủ dự án trước khi triển khai.*
