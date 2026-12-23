# THANH DO IT — Cổng thông tin Khoa Công nghệ thông tin

Website giới thiệu, truyền thông và quản trị nội dung của Khoa CNTT – Trường Đại học Thành Đô, tập trung vào Khoa học Dữ liệu, Hệ thống Thông tin, nghiên cứu khoa học, đồ án sinh viên (Thadoer), Học kỳ Doanh nghiệp (WILL) và hợp tác doanh nghiệp.

**Repository:** [HungCV10/thanhdo-cntt](https://github.com/HungCV10/thanhdo-cntt) · **Nhánh chính:** `main`

> **Đọc trước khi phát triển:** README này phản ánh cấu trúc mã nguồn đã rà soát ngày 21/12/2026, tại commit [cc77aa8](https://github.com/HungCV10/thanhdo-cntt/commit/cc77aa84fdadf7bf203e42ba3d7ea6b8cd26f7fa). Các tài liệu trong `docs/` là tài liệu thiết kế/kế hoạch ban đầu; một số nội dung không còn khớp với code hiện hành. Ưu tiên routes, migrations, models, resources và lockfiles khi có mâu thuẫn. Trạng thái dưới đây được xác định từ mã nguồn, chưa xác nhận bằng chạy ứng dụng/kiểm thử trên môi trường thật.

## 1. Công nghệ

| Thành phần | Phiên bản / cách sử dụng |
| --- | --- |
| PHP | ^8.2 theo Composer; kiểm tra extensions trước khi cài |
| Laravel | ^11.0; lockfile v11.57.1 |
| Filament | ^5.11; lockfile v5.11.1 (không phải Filament 3 trong tài liệu cũ) |
| Livewire | v4.4.8 qua Filament |
| Frontend | Blade server-side rendering, Tailwind CSS 3.4.19, Alpine.js 3 qua CDN, Font Awesome 6.5.0 |
| Build frontend | Vite 5.4.21, Laravel Vite Plugin 1.3.0, PostCSS, Axios |
| Database | SQLite mặc định trong .env.example; hỗ trợ MySQL qua cấu hình Laravel |
| Lưu trữ | Laravel Filesystem, disk public, liên kết public/storage |
| Kiểm thử | PHPUnit ^10.5, Laravel TestCase |
| Quản lý thư viện | Composer 2.2+, npm và các lockfile |

Đây là ứng dụng **Laravel monolith MVC**: website công khai và CMS admin cùng sử dụng một backend/database. Không có frontend SPA hoặc REST API riêng được khai báo trong bootstrap hiện tại.

## 2. Kiến trúc và cấu trúc thư mục

~~~text
thanhdo-cntt/
├── app/
│   ├── Console/Commands/SyncThanhDoOfficialData.php
│   ├── Http/Controllers/          # Xử lý request website công khai
│   ├── Models/                    # Eloquent, quan hệ và query scopes
│   ├── Services/
│   │   ├── DocumentArticleImporter.php
│   │   └── ThanhDoOfficialDataSync.php
│   ├── Filament/
│   │   ├── Resources/             # CMS: Resource / Pages / Schemas / Tables
│   │   └── Widgets/               # Dashboard quản trị
│   └── Providers/
│       ├── AppServiceProvider.php # Pagination Blade mặc định
│       └── Filament/AdminPanelProvider.php
├── bootstrap/                    # Đăng ký routes/providers/middleware
├── config/                       # Cấu hình Laravel
├── database/
│   ├── migrations/                # Schema thực tế, có migration xóa module cũ
│   ├── seeders/                   # Admin, dữ liệu khởi tạo
│   └── factories/
├── docs/                          # Tài liệu thiết kế ban đầu
├── public/                        # Web root, logo, file mẫu HTML
├── resources/
│   ├── css/app.css                 # Tailwind và style dùng chung
│   ├── js/                         # Entry Vite
│   └── views/
│       ├── layouts/app.blade.php   # Header, navigation, footer, SEO
│       ├── pages/                  # Trang công khai theo nghiệp vụ
│       ├── components/             # Pagination
│       └── filament/               # Branding, style và widget admin
├── routes/
│   ├── web.php                    # URL công khai, sitemap, file mẫu
│   └── console.php
├── storage/                       # Upload, logs, cache runtime
├── tests/                         # Feature + Unit
├── .env.example
├── composer.json / composer.lock
├── package.json / package-lock.json
└── README.md
~~~

### Luồng xử lý chính

- Công khai: browser → `routes/web.php` → Controller hoặc route closure → Eloquent/DB → Blade layout + page → HTML.
- Quản trị: `/admin` → Filament authentication → Resource → Page/Form/Table → Eloquent/DB hoặc Service → cập nhật nội dung hiển thị công khai.
- File: upload qua Filament → disk public → lưu đường dẫn tương đối trong DB → hiển thị qua `asset('storage/...')`; một số ảnh khởi tạo dùng URL HTTPS bên ngoài.
- Cài đặt: `SiteSetting::get(key, default)` tải các setting, cache 3600 giây; model xóa cache khi lưu/xóa. Header/footer đọc setting liên hệ và thông tin trường.

## 3. Chức năng và tuyến đường công khai

Tất cả route công khai nằm tại [routes/web.php](routes/web.php). Các trang chi tiết phần lớn truy vấn theo slug, trả 404 nếu không tồn tại.

| URL (GET trừ khi ghi khác) | Route name / nơi xử lý | Chức năng |
| --- | --- | --- |
| / | home — HomeController@index | Tin mới, thông báo, dự án, nghiên cứu, đối tác, sự kiện |
| /gioi-thieu | about — closure | Giới thiệu Khoa; Blade pages/about/index |
| /chuong-trinh-dao-tao | curriculum — closure | Chương trình đào tạo và bài viết hai lĩnh vực |
| /tin-tuc | posts.index — PostController@index | Bài đã xuất bản, tìm kiếm q, phân trang 6, tin nổi bật |
| /tin-tuc/danh-muc/{slug} | posts.category — PostController@byCategory | Lọc theo chuyên mục |
| /tin-tuc/{slug} | posts.show — PostController@show | Bài chi tiết, tăng view_count, 3 bài liên quan |
| /su-kien; /su-kien/{slug} | events.index/show — EventController | Sự kiện và bài viết hoạt động |
| /du-an-sinh-vien; /du-an-sinh-vien/{slug} | projects.index/show — StudentProjectController | Đồ án công khai, công nghệ, demo/GitHub |
| /nghien-cuu; /nghien-cuu/{slug} | research.index/show — ResearchController | Công trình, bộ lọc type/year, bài viết liên quan |
| /doanh-nghiep; /doanh-nghiep/{slug} | partners.index/show — PartnerController | Đối tác, WILL và hợp tác |
| /lien-he | contact — ContactController@index | Form liên hệ Khoa |
| POST /lien-he | contact.store — ContactController@store | Validate, lưu yêu cầu vào DB, redirect kèm flash message |
| /sitemap.xml | sitemap — closure | Sitemap XML các trang chính, bài đã xuất bản, đồ án công khai |
| /samples/bai-viet-giang-vien-khdl.docx | samples.docx — closure | Tạo file Word mẫu bằng ZipArchive |
| /samples/bai-viet-bo-cuc-tu-do-httt.html | file tĩnh public/samples/ | Mẫu HTML nhập bài |
| /up | Laravel health route | Kiểm tra ứng dụng khởi động |

**Chi tiết truy vấn:** Post::published() chỉ lấy status published, published_at khác null và không vượt thời gian hiện tại. StudentProject::public() lọc is_public=true. Event::upcoming() dựa trên status upcoming, sắp xếp start_datetime (không tự đối chiếu ngày hiện tại). Trang sự kiện, nghiên cứu, đồ án và đối tác có hai tập phân trang độc lập (`page` và `post_page`). Trang nghiên cứu nhận type project/research hoặc paper, year dạng số.

### Danh mục quyết định bài viết xuất hiện ở đâu

Bài viết là trung tâm nội dung. Ngoài trang tin tức chung, bài đã xuất bản được kéo sang các trang chuyên ngành theo **slug của Category**, không phải theo tên hiển thị. Sáu slug chuẩn trong ThanhDoOfficialDataSync:

| Slug chuẩn | Trang đưa bài vào |
| --- | --- |
| tin-tuc-su-kien | Sự kiện (và Tin tức chung) |
| nganh-khoa-hoc-du-lieu | Chương trình đào tạo |
| nganh-he-thong-thong-tin | Chương trình đào tạo |
| nghien-cuu-khoa-hoc | Nghiên cứu |
| do-an-sinh-vien-thadoer | Đồ án sinh viên |
| hoc-ky-doanh-nghiep-will | Doanh nghiệp |

Code còn chấp nhận một số slug cũ như tin-tuc-hoat-dong-khoa, khoa-hoc-du-lieu-va-httt và hop-tac-quoc-te trong các truy vấn tương ứng. Trang chủ ưu tiên chuyên mục thong-bao nếu có, nếu không lấy tin đã đăng gần đây. Không đổi các slug tùy ý; kiểm tra cả controller, route closure, sync service và dữ liệu trước khi cập nhật danh mục.

## 4. Admin CMS

- Truy cập `/admin` (trang đăng nhập `/admin/login`); cấu hình tại [AdminPanelProvider.php](app/Providers/Filament/AdminPanelProvider.php).
- Filament tự discovery resources, pages, widgets. Mỗi module thường có `*Resource.php`, `Pages/List*.php`, `Create*.php`, `Edit*.php`, `Schemas/*Form.php`, `Tables/*Table.php`.
- Dashboard: AdminWorkdeskWidget (view `cms-workdesk.blade.php`), StatsOverview, PendingPostsWidget và LatestPostsWidget. Có lối tắt mở trực tiếp import Word, tạo bài, xem bản nháp, sự kiện, đồ án, nghiên cứu và hộp thư. Thống kê dùng trạng thái công khai thực tế, bài hẹn giờ, bài cần kiểm tra, liên hệ mới và sự kiện upcoming chưa đến giờ bắt đầu. Admin hiển thị tiếng Việt theo bộ dịch Filament.

| Nhóm admin | Resource hoạt động theo code | Nội dung |
| --- | --- | --- |
| Nội dung & Tin tức | Posts, Categories, Events | Bài viết, chuyên mục, sự kiện |
| Học thuật & Nghiên cứu | StudentProjects, ResearchProjects | Đồ án, công trình |
| Liên hệ & Hợp tác | Partners, ConsultationRequests | Đối tác, hộp thư liên hệ |
| Hệ thống | Users, SiteSettings, AdminAuditEntries | Tài khoản quản trị, cấu hình cổng thông tin, nhật ký chỉ đọc |

Các Resource trên có trang list/create/edit; thao tác xóa tùy cấu hình page/table. Filament dùng Schema API phiên bản 5, không áp dụng nguyên mẫu Form API từ các hướng dẫn Filament 3.

### Quản lý bài viết và chuyên mục

- `PostPublicationState` dùng chung cho dashboard, danh sách và trang duyệt. Bản nháp dùng `status=draft`; đã đăng đáp ứng `Post::published()`; hẹn giờ dùng `status=published` với `published_at` tương lai; lưu trữ dùng `status=archived`; bài có trạng thái không hợp lệ hoặc thiếu ngày đăng thuộc nhóm Cần kiểm tra. Không cần migration cho trạng thái lưu trữ.
- Danh sách có các tab trạng thái, tìm theo tiêu đề/slug/tóm tắt và lọc chuyên mục, tác giả, nổi bật, khoảng ngày đăng. Dùng **Kiểm tra bài** để duyệt nội dung. Có thể gỡ bài hoặc hủy lịch về bản nháp, lưu trữ từng bài hoặc hàng loạt. Lưu trữ giữ nội dung và URL, gỡ bài khỏi public và sitemap. Khôi phục về bản nháp sẽ xóa thời điểm đăng cũ.
- **Thùng rác:** bài lưu trữ có thể được xóa mềm. Các bài trong thùng rác bị loại khỏi các truy vấn thông thường, URL và sitemap; vẫn giữ slug, dấu vân tay import, ảnh, tác giả và chuyên mục. Khôi phục đưa bài về bản nháp. Xóa vĩnh viễn chỉ thực hiện từng bài trong thùng rác, có xác nhận, xóa cả lịch sử phiên bản và giữ nhật ký quản trị. Không tự dọn ảnh hoặc thùng rác.
- Khi tạo/sửa nội dung và xuất bản, `PostLifecycle` sử dụng bộ lọc HTML của preview. Khi chỉnh bài import, giữ wrapper của bố cục cũ nếu trình soạn thảo loại bỏ wrapper. Các bài cũ chưa chỉnh nội dung không được tự động chuyển đổi HTML.
- `Category::SYSTEM_SLUGS` bảo vệ sáu slug chuẩn và bốn slug tương thích còn được controller/route sử dụng. Được đổi tên hiển thị nhưng không đổi slug hoặc xóa chuyên mục hệ thống. Chuyên mục tùy chỉnh chỉ xóa khi không có bài viết. Đổi tên không tự sinh lại slug đã tồn tại.
- Tài khoản có bộ lọc vai trò/trạng thái, nút khóa và mở khóa qua service `AdminAccounts`. Các điều kiện bảo vệ tài khoản đang đăng nhập và thu hồi phiên được giữ nguyên.

### Lịch sử chỉnh sửa và nhật ký quản trị

- Migration `2026_12_23_000001_add_post_history_and_admin_audit.php` bổ sung `posts.deleted_at`, bảng `post_revisions` (snapshot nội dung và metadata), bảng `admin_audit_entries` (nhật ký). Không phục hồi module `activity_logs` cũ. Chạy migration mới trên môi trường đã xác nhận và sao lưu.
- **Lịch sử chỉnh sửa** truy cập từ bảng bài viết, form sửa và trang duyệt. Observer lưu phiên bản khi tạo/import hoặc thay đổi trường nội dung/trạng thái. Bài có từ trước migration được ghi snapshot gốc trước thay đổi đầu tiên. Chỉ tăng lượt xem không tạo phiên bản. Lưu Post và phiên bản trong cùng giao dịch.
- Trang lịch sử cho phép chọn phiên bản và so sánh với nội dung hiện tại qua hai iframe đã lọc HTML và sandbox. Khôi phục phiên bản giữ URL, tác giả, lượt xem và dấu vân tay hiện tại, đưa nội dung/chuyên mục/ảnh/SEO cũ về bản nháp. Nếu chuyên mục cũ đã bị xóa, giữ chuyên mục hiện tại. Phiên bản đang lưu vẫn nằm trong lịch sử.
- **Hệ thống → Nhật ký quản trị** là bảng chỉ đọc dành cho admin hoạt động. Ghi thao tác tạo/import, cập nhật, xuất bản, hẹn giờ, lưu trữ, thùng rác, khôi phục, xóa vĩnh viễn bài, thay đổi chuyên mục/tài khoản/cấu hình và đăng nhập/đăng xuất Admin thành công. Nhật ký lưu định danh, tên người thực hiện, loại thao tác, thời gian và tên trường thay đổi. Không lưu mật khẩu, hash mật khẩu, cookie/session token, giá trị cấu hình, HTML bài viết hoặc dữ liệu liên hệ. Snapshot bài viết chỉ nằm trong bảng phiên bản, truy cập qua Admin.
- Không sửa hàng loạt bài bằng query builder bỏ qua Eloquent events nếu cần ghi lịch sử. Đưa các bảng lịch sử và nhật ký vào quy trình backup. Chưa tự động xóa lịch sử hoặc đặt thời hạn lưu; cần thống nhất chính sách vận hành. Rollback migration này xóa hai bảng lịch sử/nhật ký, các bài trong thùng rác trở về trạng thái lưu trữ; sao lưu trước khi rollback.
- Kiểm thử bằng `php vendor/bin/phpunit --filter="PostHistoryTest|OfficialSyncTest"`. Kiểm thử migration/rollback dùng SQLite riêng; chưa xác minh migration trên MySQL hosting.

### Phân quyền và liên hệ

- `User::canAccessPanel()` chỉ cho role admin **và** is_active=true; role user không vào admin.
- Password được cast hashed, password và remember_token ẩn khi serialize. Laravel web middleware hỗ trợ session/CSRF; Filament có Authenticate. Mật khẩu mới cần ít nhất 12 ký tự có chữ và số, tối đa 72 byte. Form tạo mặc định role user. Admin không thể tự xóa, khóa hoặc hạ quyền. Với tài khoản có bài viết, dùng chức năng khóa thay cho xóa.
- Khi sửa mật khẩu, quyền, email hoặc trạng thái qua CMS, hệ thống đổi remember token và thu hồi các phiên DB của tài khoản nếu dùng session driver database. Driver khác cần cơ chế thu hồi phù hợp hạ tầng. Cookie phiên mặc định Secure khi APP_ENV=production, cần HTTPS.
- Không thấy route đăng ký/đăng nhập công khai riêng hoặc phân quyền chi tiết theo module; website public không cần đăng nhập.
- Form liên hệ yêu cầu full_name, phone hợp lệ theo regex VN; email/topic/message tùy chọn. Request tạo status new, lưu IP, rate limit 5 lần/phút/IP. Admin theo dõi status new/contacted/completed/cancelled và admin_note. Chưa có luồng gửi email tự động ở ContactController.
- Không đưa dữ liệu liên hệ thực tế hay mật khẩu quản trị vào Git, README hoặc log công khai.

## 5. Database hiện hành

Migrations là nguồn xác thực schema cho một database mới. Các bảng nghiệp vụ đang được tạo:

| Bảng | Model | Dữ liệu và khóa quan trọng |
| --- | --- | --- |
| users | User | email unique, password, role, avatar, is_active |
| categories | Category | name, slug unique, description, sort_order |
| posts | Post | category_id, user_id, slug unique, excerpt, content HTML, thumbnail, status, is_featured, view_count, published_at, SEO, dấu vân tay import unique, deleted_at |
| post_revisions | PostRevision | post_id, actor_id nullable, snapshot JSON, event, changed_fields, restored_from_id, created_at |
| admin_audit_entries | AdminAuditEntry | actor_id nullable, action, subject_type/id, details JSON không chứa giá trị nhạy cảm, created_at |
| events | Event | slug unique, thời gian, địa điểm, status, registration_url |
| student_projects | StudentProject | slug unique, problem_statement, solution, technologies CSV, team_members, academic_year, video/demo/github, is_featured/is_public |
| research_projects | ResearchProject | slug unique, type, authors, year, publication, DOI URL, content, is_featured |
| partners | Partner | slug unique, logo, website_url, cooperation, internship_info, sort_order, is_featured |
| consultation_requests | ConsultationRequest | full_name, phone, email, topic, message, status, admin_note, ip_address |
| site_settings | SiteSetting | key unique, value, type, group, label |

Laravel còn tạo password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs. Session/cache/queue mặc định sử dụng database trong .env.example.

Quan hệ chính được migration tạo:

~~~text
categories 1 ── N posts   (category_id, restrictOnDelete)
users      1 ── N posts   (user_id, restrictOnDelete)
~~~

Các model còn quan hệ Post::images(), Lecturer::projects(), PostImage::post(), Media::uploader(), ActivityLog::user(), nhưng các bảng/khóa liên quan không có trong schema hiện hành (xem mục 8). Không gọi các quan hệ này khi chưa khôi phục module và migration phù hợp.

## 6. Import bài viết từ giảng viên

**File cần đọc:** [DocumentArticleImporter.php](app/Services/DocumentArticleImporter.php), [ListPosts.php](app/Filament/Resources/Posts/Pages/ListPosts.php), [PostForm.php](app/Filament/Resources/Posts/Schemas/PostForm.php), [show.blade.php](resources/views/pages/posts/show.blade.php).

1. Trong danh sách bài viết, chọn **Import bài từ Giảng viên**, tải tài liệu, chọn chuyên mục dự kiến và bố cục. Hệ thống tạo từng bản nháp với tác giả đang đăng nhập và `published_at` trống rồi mở trang kiểm tra bài đầu tiên. Kết quả từng tệp (bản nháp, lỗi, trùng tài liệu và cảnh báo) được lưu trong phiên quản trị hiện tại để chuyển nhanh giữa các bài. Các bản nháp vẫn truy cập được từ danh sách sau khi hết phiên.
2. Trang **Kiểm tra bài** trong CMS có mô phỏng desktop 1024px và mobile 390px bằng iframe sandbox, không tăng lượt xem hoặc đưa bài vào website công khai. Admin có thể sửa tiêu đề, tóm tắt, chuyên mục cuối cùng, chọn ảnh có sẵn trong bài và điều chỉnh SEO; dùng **Chỉnh sửa nội dung** nếu cần sửa văn bản hoặc tải ảnh khác, sau đó lưu và mở lại preview. Nút **Lưu bản nháp** giữ bài chưa công khai. Nút **Xuất bản / Hẹn giờ** yêu cầu xác nhận và dùng thời điểm hiện tại hoặc thời điểm đã chọn. Nếu nội dung đã thay đổi từ khi mở trang duyệt, hệ thống yêu cầu tải lại trước khi đăng.
3. Trong form tạo/sửa, nhập nhanh điền nội dung và chuyển trạng thái trên form sang bản nháp. Bài cũ chỉ thay đổi khi bấm lưu. Lưu ở trạng thái nháp sẽ gỡ bài đang công khai. Nút xem trước trên trang chỉnh sửa đọc bài đã lưu.

Hai luồng dùng `DocumentArticleImporter::import(UploadedFile, layoutStyle)` và các lớp trong [app/Services/Documents](app/Services/Documents).

- Tối đa 10 tệp, tổng 50 MB. Giới hạn PHP và Livewire áp dụng trước, mặc định Livewire là 12 MB mỗi tệp. Không tăng giới hạn chung chỉ để nhập bài.
- DOCX tối đa 20 MB, 1.500 thành phần, tổng giải nén theo metadata tối đa 100 MB, mỗi thành phần tối đa 10 MB. XML được đọc tối đa 2 MB mỗi tệp. Không hỗ trợ tài liệu mã hóa, macro hay ảnh liên kết ngoài trong DOCX.
- [DocxParser.php](app/Services/Documents/DocxParser.php) đọc OOXML bằng PHP ZipArchive và DOMXPath, không cần cài Word hoặc LibreOffice trên máy chủ. Ưu tiên style Title, Heading 1 đầu bài hoặc dòng tiêu đề ngắn. Nếu không nhận diện được, dùng tên file và cảnh báo. Đọc styles.xml, numbering.xml, thứ tự văn bản/ảnh, danh sách bullet và đánh số nhiều cấp, caption ảnh, bảng gộp hàng/cột và bảng lồng nhau. Cùng một ảnh được trích xuất một lần theo quan hệ trong tài liệu; ưu tiên ảnh trong thân bài từ 300×160 pixel trở lên làm thumbnail.
- Import tự đề xuất mô tả từ đoạn văn, tiêu đề và mô tả SEO; hai luồng dùng chung cách sinh slug không trùng với bài đã có. Khi sửa bài, đổi tiêu đề hoặc nhập Word mới vẫn giữ slug hiện tại.
- Migration 2026_12_22_000001 bổ sung hai cột nullable, unique cho SHA-256 của tệp gốc và nội dung chuyển đổi (có tính đến ảnh). Chạy migration mới sau khi xác nhận môi trường và sao lưu. Import hàng loạt bỏ qua tài liệu trùng, mở liên kết bài hiện có và giữ nguyên nội dung đã lưu. Với bài cũ hoặc bài nhập nhanh chưa có dấu vân tay, kiểm tra bổ sung theo tiêu đề và nội dung đã chuyển đổi. Nhận diện này không đồng nghĩa so sánh ngữ nghĩa mọi bản Word khác nhau.
- Nội dung chuyển đổi dùng HTML responsive đã lọc, có cảnh báo cho kiểu đánh số chưa hỗ trợ và một số đối tượng Word phức tạp. Không bảo đảm bố cục in, SmartArt, textbox, biểu đồ, công thức hoặc chú thích cuối trang. Kiểm tra nội dung trong CMS trước khi xuất bản. Bộ kiểm thử dùng DOCX mẫu OOXML tự tạo, chưa thay cho kiểm thử tài liệu Word thực tế.
- HTML/HTM, Markdown/ TXT dùng UTF-8, tối đa 2 MB. Markdown bỏ HTML thô. Symfony HTML Sanitizer lọc nội dung theo danh sách cho phép. HTML tùy chỉnh mất CSS riêng, DOCX chỉ giữ một số màu, căn lề và kích thước chữ. Kiểm tra bố cục trước khi đăng.
- Ảnh nhúng JPEG, PNG, WebP tối đa 25 megapixel mỗi ảnh, 50 ảnh và tổng 50 MB. Ảnh đã trích xuất lưu trên disk public tại `posts/imported/` kể cả khi bài chưa xuất bản. Không dùng tài liệu có ảnh mật. Hủy form sau khi nhập nhanh có thể để lại ảnh chưa được liên kết với bài.
- Tệp nguồn được xử lý trực tiếp trong thư mục tạm Livewire trên disk local theo cấu hình mặc định, xóa khi xử lý xong hoặc gặp lỗi chuyển đổi. Tệp bị hủy trước khi xử lý phụ thuộc cơ chế dọn tệp của Livewire.
- Giữ ba bố cục `freeform_full`, `academic_box`, `standard` với wrapper `tdu-imported-article` và `data-imported-layout` tại đầu ra importer. Việc lọc áp dụng cho tài liệu nhập mới, không sửa dữ liệu cũ hoặc thay thế kiểm soát HTML khi soạn thủ công.
- Kiểm thử bằng `php vendor/bin/phpunit --filter="ArticleImportTest|ArticleReviewTest"`.

## 7. Khởi tạo và đồng bộ dữ liệu

[ThanhDoOfficialDataSync.php](app/Services/ThanhDoOfficialDataSync.php) chứa dữ liệu khởi tạo được hard-code cho website, kết hợp tải một số ảnh từ thanhdo.edu.vn xuống public disk (`tdu-official/`) và fallback URL ngoài. Đây **không phải** API đồng bộ toàn bộ nội dung trực tiếp từ website trường; phải xác minh nội dung mẫu trước khi công bố thật.

- Sau migration trên cơ sở dữ liệu mới, chạy lệnh tương tác `php artisan tdu:create-admin` để nhập tên, email và mật khẩu ẩn hai lần. Lệnh chỉ dùng khi chưa có admin hoạt động. Không cấp quyền lại cho email đã tồn tại.
- `AdminUserSeeder` chỉ kiểm tra điều kiện có admin hoạt động. `DemoDataSeeder` bổ sung dữ liệu mẫu và tạo liên hệ mẫu khi hộp thư trống. Dữ liệu mẫu có thể được công khai ngay. Chỉ seed trên môi trường mới được phép.
- `php artisan tdu:sync-official --dry-run` đếm các bản ghi còn thiếu và đã có theo slug/key, kể cả khi phiên bản hiện tại đã đồng bộ. Không tải ảnh, không ghi dữ liệu. Thống kê không bao gồm cờ phiên bản hoặc liên hệ demo.
- Lệnh đồng bộ thông thường kiểm tra `site_settings.data_sync_version`. `--force` chỉ bỏ qua kiểm tra phiên bản. Các bản ghi trùng slug/key được giữ nguyên, kể cả bài nháp. Không đổi schema, chuyển chuyên mục, xóa dữ liệu hay tạo tài khoản. Bài mẫu mới sử dụng admin hoạt động có ID nhỏ nhất làm tác giả.
- Tải ảnh qua HTTPS có xác minh chứng chỉ, không theo chuyển hướng. Tệp mới phải là JPEG tối đa 5 MB, 25 megapixel. Khi tải thất bại dùng URL dự phòng. Tải ảnh diễn ra trước giao dịch DB nên ảnh đã lưu có thể còn lại nếu giao dịch thất bại.
- Các thay đổi DB và cập nhật phiên bản nằm trong một giao dịch. Sao lưu và kiểm tra môi trường trước khi đồng bộ vì nội dung mới có thể hiển thị công khai.

## 8. Trạng thái hiện tại và phần còn tồn tại từ thiết kế cũ

| Module | Trạng thái trong repository |
| --- | --- |
| Website công khai, bài viết/chuyên mục, sự kiện, đồ án, nghiên cứu, doanh nghiệp, liên hệ | Route/controller/view và schema hiện có |
| Admin 9 module, dashboard, import bài viết | Mã nguồn hiện có |
| Giảng viên (Lecturer) | Model/controller/view còn; chưa có route công khai; LecturerResource ẩn và canAccess=false; migration up xóa lecturers |
| Kho học liệu (Resource) | Model/controller/view còn; chưa có route công khai; ResourceResource ẩn và canAccess=false; migration up xóa resources |
| Media library | Model/Filament Resource còn; Resource ẩn và canAccess=false; migration up xóa media |
| PostImage/gallery | Model và quan hệ còn; migration up xóa post_images |
| ActivityLog | Model cũ còn, migration up xóa activity_logs. Nhật ký hiện hành là module AdminAuditEntries dùng bảng admin_audit_entries mới. |
| StudentProject–Lecturer | Quan hệ Lecturer::projects() còn nhưng migration student_projects không có lecturer_id |
| API riêng | Không đăng ký routes/api.php trong bootstrap |
| Kiểm thử nghiệp vụ | Có bộ Feature test SQLite độc lập cho CMS, import, quyền, lịch sử, thùng rác, đồng bộ và website công khai |

Không kích hoạt các module cũ chỉ vì thấy file PHP. Nếu chủ dự án yêu cầu phục hồi, cần migration mới, quan hệ, routes, phân quyền, UI, test; kiểm tra dữ liệu thực tế và tránh sửa migration đã chạy trên server.

## 9. Cài đặt môi trường phát triển

### Yêu cầu

PHP tương thích lockfile (từ 8.2), Composer, Node.js tương thích Vite 5 (khuyến nghị Node 22 LTS), npm, SQLite hoặc MySQL. Bật các extension theo Composer, gồm intl, mbstring, openssl, PDO và driver DB phù hợp; chức năng import DOCX cần zip, dom/xml. Kiểm tra `composer check-platform-reqs` sau khi cài. Có thể sử dụng Laragon/XAMPP hoặc PHP CLI trên Windows; terminal phải trỏ đúng PHP mong muốn.

~~~bash
git clone https://github.com/HungCV10/thanhdo-cntt.git
cd thanhdo-cntt
composer install
npm ci
~~~

Tạo .env nếu chưa tồn tại. Windows PowerShell:

~~~powershell
Copy-Item .env.example .env
~~~

Linux/macOS/Git Bash:

~~~bash
cp .env.example .env
~~~

Tạo app key cho môi trường **mới**:

~~~bash
php artisan key:generate
~~~

Chọn database trong .env:

- SQLite mặc định: tạo file `database/database.sqlite` nếu chưa tồn tại (PowerShell: `New-Item -ItemType File database/database.sqlite`; Linux/macOS: `touch database/database.sqlite`), dùng DB_CONNECTION=sqlite.
- MySQL: tạo database rỗng, cấu hình theo ví dụ (thay tên/tài khoản/mật khẩu phù hợp).

~~~dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thanhdo_it
DB_USERNAME=your_db_user
DB_PASSWORD=your_local_password
~~~

Sau khi đã kiểm tra đúng DB:

~~~bash
php artisan migrate
php artisan storage:link
~~~

Sau migration, tạo tài khoản quản trị đầu tiên bằng lệnh sau trong terminal hỗ trợ nhập ẩn.

~~~bash
php artisan tdu:create-admin
~~~

Chỉ với database local mới và đã có quản trị viên, nếu muốn có nội dung mẫu:

~~~bash
php artisan db:seed
~~~

Nếu không cần dữ liệu mẫu, bỏ qua bước seed.

Chạy hai terminal:

~~~bash
php artisan serve
~~~

~~~bash
npm run dev
~~~

Website: http://127.0.0.1:8000 · Admin: http://127.0.0.1:8000/admin

Nếu không chạy dev server Vite, dùng `npm run build` để tạo asset. Nếu cần kiểm tra cập nhật dữ liệu, dùng `php artisan tdu:sync-official` sau khi đã đọc cảnh báo mục 7.

### Lệnh hữu ích

~~~bash
php artisan route:list
php artisan migrate:status
php artisan optimize:clear
php vendor/bin/phpunit
npm run build
~~~

Không chạy migrate:fresh, db:wipe, seed hoặc sync --force trên database đang sử dụng nếu chưa có kế hoạch và sao lưu. Khi mất asset, kiểm tra Vite build/dev server, APP_URL, storage link và quyền ghi storage/bootstrap/cache.

## 10. Giao diện, triển khai và các lưu ý

- Thiết kế cổng thông tin truyền thống, responsive; màu xanh #003876, cam #f37021, điểm nhấn vàng #fbbf24, font Be Vietnam Pro. Class dùng chung (.portal-heading, .card, .btn-primary, .input-field, .nav-link) trong resources/css/app.css.
- Header/footer, responsive menu, search toàn site và meta SEO trong layouts/app.blade.php. AppServiceProvider đặt pagination view components.pagination.
- Sửa UI trang tương ứng trong resources/views/pages/; sửa theme admin qua AdminPanelProvider và các Blade render hooks. Tránh làm hỏng layout imported articles.
- Production: web root phải trỏ public/, kết nối DB đúng, APP_ENV=production, APP_DEBUG=false, APP_URL đúng HTTPS, storage link/quyền ghi đúng; build assets, migrate có sao lưu, cấu hình worker nếu phát sinh job. Không commit .env, database thật, uploads hoặc credentials.
- Rà soát các tài khoản mẫu được tạo bởi phiên bản cũ. Bản cập nhật không tự đổi mật khẩu hiện có. Bảo đảm máy chủ có CA hợp lệ để xác minh TLS.
- Kiểm tra bảo mật importer/render raw HTML như mục 6; xem lại validation upload, giới hạn kích thước và dọn file tạm.
- Sitemap phát sinh các URL chính, Post và StudentProject; chưa bao gồm toàn bộ detail event/research/partner. Kiểm tra SEO URL ảnh ngoài vì một số view xử lý URL tuyệt đối và path tương đối khác nhau.
- Chạy `php vendor/bin/phpunit` từ thư mục gốc với PHP có PDO SQLite. Để kiểm tra riêng quyền Admin, dùng `php vendor/bin/phpunit --filter=AdminAccessTest`.
- `phpunit.xml` ép dùng SQLite `:memory:`. Mỗi Feature test chạy migration trên kết nối mới, không seed. `Tests\TestCase` chỉ dùng file môi trường `.env.testing` nếu có, tạo khóa tạm và dừng nếu có cache cấu hình hoặc kết nối không phù hợp. Chạy trên bản phát triển không có cache cấu hình. Không cần sao chép `.env` thật.
- Feature test kiểm tra trang công khai, quyền CMS, thời điểm xuất bản, đồ án riêng tư, sitemap, import và thao tác Livewire liên quan. Test bỏ qua Vite và dùng phiên đăng nhập giả lập. Cần kiểm tra trình duyệt và đăng nhập thực tế riêng. Unit hiện là test ví dụ. Có test quản lý tài khoản và đồng bộ với HTTP giả lập. Chưa có test gửi liên hệ.
- Các vấn đề này là ghi nhận khi đọc code, không phải bản vá hoặc kết quả kiểm thử thực tế.

## 11. Bản đồ đọc nhanh dành cho AI/Codex

Khi tiếp tục phát triển, **đọc README trước**, sau đó chỉ đọc file liên quan đến nhiệm vụ (cộng route/model/migration nếu có thay đổi dữ liệu). Không cần quét lại tất cả file framework, tài liệu cũ, lockfile, vendor hay node_modules cho mỗi yêu cầu.

| Công việc | File cần xem trước |
| --- | --- |
| Thay menu, header/footer, SEO | resources/views/layouts/app.blade.php; routes/web.php; SiteSetting.php |
| Thay trang chủ | HomeController.php; resources/views/pages/home/index.blade.php |
| Thay chương trình đào tạo | routes/web.php (curriculum); pages/curriculum/index.blade.php; Category/Post; sync service |
| Sửa bài viết, tìm kiếm, phân loại | PostController.php; Post.php; Category.php; pages/posts/; Filament/Resources/Posts/ |
| Lịch sử bài viết, thùng rác, nhật ký | Post.php; PostHistoryObserver.php; PostHistory.php; AdminModelObserver.php; AdminAudit.php; Posts/Pages/HistoryPost.php; AdminAuditEntries/ |
| Import Word/HTML/Markdown | DocumentArticleImporter.php; Posts/Pages/ListPosts.php; Posts/Schemas/PostForm.php; pages/posts/show.blade.php |
| Sự kiện / dự án / nghiên cứu / đối tác | Controller tương ứng; model; pages/events, projects, research, partners; Filament Resource |
| Liên hệ và hộp thư | ContactController.php; routes/web.php; ConsultationRequest.php; pages/contact/; ConsultationRequests/ |
| Đổi giao diện admin | Providers/Filament/AdminPanelProvider.php; views/filament/admin/; Widgets/ |
| DB, schema, dữ liệu mẫu | database/migrations/; database/seeders/; ThanhDoOfficialDataSync.php; Models/ |
| Auth, quyền admin | User.php; AdminPanelProvider.php; Users/; config/auth.php |
| Phân trang | AppServiceProvider.php; views/components/pagination.blade.php; controller |

### Nguyên tắc làm việc

1. Xem branch/commit và Git status trước khi thay đổi; bảo toàn chỉnh sửa có sẵn của chủ dự án.
2. Dùng route name, slug, query scopes, cấu trúc Resource/Schemas/Tables sẵn có; không tạo stack/framework mới nếu không có yêu cầu.
3. Nội dung public phải giữ điều kiện xuất bản/công khai. Dùng Blade escape bình thường; raw HTML chỉ theo luồng nội dung đã xác minh.
4. Khi chỉnh schema, thêm migration tương thích, không tự reset DB hay chạy đồng bộ dữ liệu thật.
5. Không tự phục hồi module bị tắt; báo rõ tác động và thực hiện khi được yêu cầu.
6. Chỉ sửa phạm vi cần thiết; kiểm tra route/view/model, chạy test/build phù hợp nếu môi trường cho phép. Nêu rõ nếu chưa chạy được.
7. Cập nhật README cùng các thay đổi lớn về module, schema, URL, công nghệ hay quy trình khởi tạo, để đây luôn là bản đồ dự án đáng tin cậy.

## 12. Tài liệu thiết kế tham khảo

- [PROJECT_PLAN.md](docs/PROJECT_PLAN.md) — mục tiêu, phạm vi, kế hoạch.
- [SYSTEM_ARCHITECTURE.md](docs/SYSTEM_ARCHITECTURE.md) — kiến trúc thiết kế ban đầu.
- [DATABASE_DESIGN.md](docs/DATABASE_DESIGN.md) — mô hình dữ liệu thiết kế (khác schema hiện tại ở module bị xóa).
- [SITEMAP.md](docs/SITEMAP.md) — sitemap ban đầu (có các route chưa hoạt động).
- [UI_DESIGN_GUIDE.md](docs/UI_DESIGN_GUIDE.md) — quy ước thiết kế giao diện.
- [DEVELOPMENT_ROADMAP.md](docs/DEVELOPMENT_ROADMAP.md) — lộ trình ban đầu, không dùng ô checkbox làm bằng chứng triển khai.

**Thứ tự ưu tiên khi tài liệu khác thực tế:** mã nguồn và lockfile hiện hành → README cập nhật → tài liệu thiết kế trong docs/.
