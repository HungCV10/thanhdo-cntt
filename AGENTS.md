# AGENTS.md — Hướng dẫn làm việc với THANH DO IT

Áp dụng cho toàn bộ repository `HungCV10/thanhdo-cntt` trừ khi thư mục con có hướng dẫn AGENTS.md cụ thể hơn.

## 1. Bắt đầu mỗi nhiệm vụ

- Đọc [README.md](README.md), đặc biệt mục bản đồ đọc nhanh dành cho AI/Codex.
- Xác định đúng nhánh, thư mục làm việc và phạm vi yêu cầu. Nếu có working copy, kiểm tra `git status --short` và các chỉnh sửa chưa commit trước khi sửa file.
- Chỉ mở những route, controller, model, migration, Blade view, Filament Resource, service và test liên quan. Không quét toàn bộ project nếu không cần thiết; không đọc vendor/, node_modules/, file build hay lockfile trừ khi nhiệm vụ liên quan đến dependency/build.
- README là bản đồ dự án, không thay thế việc kiểm tra code liên quan. Ưu tiên mã nguồn hiện hành, migration và lockfile khi tài liệu trong docs/ khác thực tế.
- Với thay đổi nhiều file, nêu kế hoạch ngắn trước khi triển khai. Nếu yêu cầu mơ hồ và ảnh hưởng đến dữ liệu, bảo mật hoặc kiến trúc, hỏi chủ dự án trước.
- Giao tiếp và báo cáo bằng tiếng Việt, trừ khi chủ dự án yêu cầu ngôn ngữ khác.

## 2. Kiến trúc phải duy trì

- Laravel 11, PHP ^8.2, Filament 5.11, Livewire 4, Blade, Tailwind CSS 3, Vite 5; sử dụng đúng API theo phiên bản đã khóa trong composer.lock/package-lock.json.
- Đây là Laravel monolith MVC; website public tại /, CMS tại /admin. Không tự chuyển sang SPA, API riêng, framework khác hoặc nâng cấp major dependency ngoài phạm vi.
- Public routes: routes/web.php. Controller: app/Http/Controllers/. Model: app/Models/. Xử lý nghiệp vụ phức tạp/tái sử dụng: app/Services/.
- Filament Resource tại app/Filament/Resources/<Module>/: Resource đăng ký model và pages; Pages xử lý hành động; Schemas chứa form; Tables chứa bảng, filters và actions. Giữ cấu trúc hiện có.
- Khi thêm lớp/file PHP, tuân thủ PSR-4, PSR-12/Laravel, namespace đúng thư mục. Tên class PascalCase, method/variable camelCase, bảng/cột theo snake_case. Ưu tiên convention và naming hiện có.
- Dùng Eloquent, query scopes, named routes, validation và Laravel Filesystem. Tránh nhân bản logic, N+1 query, SQL nối chuỗi hoặc ghi file ngoài disk được cấu hình.
- Thêm comment khi giải thích nghiệp vụ đặc thù, không thêm comment hiển nhiên hoặc refactor hàng loạt chỉ để đổi style.

## 3. Bản đồ file tối thiểu

| Nhiệm vụ | Điểm bắt đầu |
| --- | --- |
| Header, footer, menu, SEO | resources/views/layouts/app.blade.php; routes/web.php; app/Models/SiteSetting.php |
| Trang chủ | app/Http/Controllers/HomeController.php; resources/views/pages/home/index.blade.php |
| Chương trình đào tạo | routes/web.php (curriculum); resources/views/pages/curriculum/index.blade.php |
| Tin tức, chuyên mục | PostController, Post, Category; resources/views/pages/posts/; app/Filament/Resources/Posts/ |
| Import bài viết | app/Services/DocumentArticleImporter.php; Posts/Pages/ListPosts.php; Posts/Schemas/PostForm.php; pages/posts/show.blade.php |
| Sự kiện, đồ án, nghiên cứu, đối tác | Controller/Model tương ứng; views/pages/ tương ứng; Filament Resource |
| Liên hệ | ContactController, ConsultationRequest, routes/web.php, pages/contact/, ConsultationRequests Resource |
| Admin, quyền truy cập | app/Providers/Filament/AdminPanelProvider.php; app/Models/User.php; Users Resource; resources/views/filament/ |
| Đồng bộ dữ liệu | app/Services/ThanhDoOfficialDataSync.php; app/Console/Commands/SyncThanhDoOfficialData.php; database/seeders/ |
| Schema | database/migrations/; model và form liên quan |

Các đường dẫn đầy đủ và route names được mô tả trong README.

## 4. Quy tắc nghiệp vụ không được phá vỡ

- Bài xuất bản công khai: dùng Post::published() (status published, có published_at và thời điểm đăng không nằm trong tương lai). Không đưa bản nháp ra public.
- Post sử dụng xóa mềm. Chỉ chuyển bài lưu trữ vào thùng rác và chỉ xóa vĩnh viễn từng bài trong thùng rác khi có xác nhận. Khôi phục bài hoặc phiên bản về trạng thái bản nháp, bảo toàn slug và kiểm tra trước khi đăng lại.
- Dùng Eloquent events khi ghi thay đổi bài, chuyên mục, tài khoản và cấu hình để giữ lịch sử/nhật ký. Không gộp thao tác ghi dữ liệu bằng query builder làm mất các sự kiện này. Không lưu giá trị mật khẩu, token, dữ liệu liên hệ hoặc giá trị cấu hình vào nhật ký quản trị.
- Đồ án công khai: dùng StudentProject::public(). Không công khai dự án is_public=false.
- Giữ slug duy nhất, route names và liên kết hiện có; nếu cần đổi URL phải kiểm tra mọi nơi sử dụng và cân nhắc redirect tương thích.
- Bài xuất hiện theo category slug tại các trang tương ứng. Sáu slug chuẩn: tin-tuc-su-kien, nganh-khoa-hoc-du-lieu, nganh-he-thong-thong-tin, nghien-cuu-khoa-hoc, do-an-sinh-vien-thadoer, hoc-ky-doanh-nghiep-will. Không đổi slug hoặc xóa category mà chưa kiểm tra liên kết và dữ liệu.
- Giữ pagination độc lập page/post_page ở các trang có hai danh sách và query string khi tìm kiếm/lọc.
- Admin yêu cầu role=admin và is_active=true qua User::canAccessPanel(); giữ CSRF, authentication và giới hạn POST /lien-he. Không tự nới phân quyền.
- Khi thay SiteSetting, sử dụng model/helpers hiện có để cache được làm mới.
- Không tự khôi phục giảng viên, kho học liệu, media library, post_images hoặc activity_logs: các module này có phần code cũ nhưng migration hiện tại xóa bảng; một số Resource bị vô hiệu hóa. Chỉ phục hồi khi chủ dự án yêu cầu, với migration, quan hệ, route, quyền và test tương ứng.

## 5. Giao diện

- Duy trì ngôn ngữ tiếng Việt, nhận diện cổng thông tin đại học: xanh #003876, cam #f37021, vàng #fbbf24, Be Vietnam Pro.
- Tái sử dụng layouts/app.blade.php, components/pagination.blade.php và class/component trong resources/css/app.css.
- Thiết kế responsive; kiểm tra desktop và mobile khi thay layout, header, menu, bảng, form hoặc trang chi tiết.
- Không đổi giao diện toàn site hoặc theme admin khi chỉ được yêu cầu sửa một trang.
- Giữ cấu trúc imported article (tdu-imported-article, data-imported-layout) và hỗ trợ ảnh từ public disk/URL hợp lệ. Kiểm tra nội dung bài viết với layout khác nhau.

## 6. Database, dữ liệu và bảo mật

- Kiểm tra migration thực tế trước khi dùng cột hoặc quan hệ. Dùng migration mới có hướng nâng cấp/rollback phù hợp; không tự sửa migration đã triển khai.
- Không chạy migrate:fresh, db:wipe, truncate, reset, seed lại, tdu:sync-official --force, truy vấn xóa/sửa hàng loạt hoặc thao tác production khi chưa có yêu cầu rõ, xác nhận môi trường đích và phương án sao lưu phù hợp.
- Seed/sync có thể ghi đè theo slug/key, xóa category tùy chỉnh và reset mật khẩu mẫu. Không mặc định chạy seed/sync để sửa một lỗi.
- Không đọc/hiển thị/commit giá trị secret, .env thật, thông tin đăng nhập, database dump, dữ liệu liên hệ cá nhân hay file upload thật. Dùng .env.example và dữ liệu test giả lập.
- Giữ validation server-side, kiểm soát quyền và các điều kiện công khai. Ưu tiên Blade escaping; không thêm render HTML thô tùy tiện.
- Import HTML/DOCX/Markdown là vùng cần kiểm tra bảo mật: MIME/extension, kích thước, archive, SVG, URL, HTML/CSS và XSS. Không tin tưởng nội dung do file import hoặc nguồn ngoài cung cấp; không mở rộng import cho người dùng công khai nếu chưa được yêu cầu và đánh giá an toàn.
- Không tắt TLS verification, CSRF, auth, validation hay platform checks để vượt qua lỗi. Nếu thấy vấn đề hiện có, ghi nhận và chỉ chỉnh trong phạm vi được giao.
- Dùng public disk và đường dẫn tương đối cho upload; không commit file runtime storage/, public/storage hoặc log.

## 7. Kiểm thử và hoàn thành

Chọn kiểm tra phù hợp với loại thay đổi; không chạy các lệnh phụ thuộc dữ liệu thật khi chưa cấu hình môi trường test tách biệt.

| Thay đổi | Kiểm tra đề xuất |
| --- | --- |
| PHP/controller/model/service | php -l file.php; php artisan test --filter=... hoặc test liên quan |
| Routes, middleware, phân quyền | php artisan route:list; test route và admin/user/inactive |
| Schema | php artisan migrate:status; thử migration/rollback trên DB test hoặc bản sao đã được phép |
| Blade/Tailwind/JS | npm run build; xem public/admin, desktop/mobile, lỗi console nếu có môi trường |
| Filament | Kiểm tra list/create/edit, validation, quyền và hành động liên quan |
| Import bài viết | Dùng file mẫu hoặc fixture giả lập; kiểm tra ảnh, slug, trạng thái, HTML và file tạm |

- Chạy test mới hoặc bổ sung test regression khi sửa lỗi/thêm nghiệp vụ có thể kiểm thử. Không ghi đè dữ liệu thật để chạy test.
- Nếu phù hợp, dùng Laravel Pint trên file đã sửa; tránh format tất cả repository gây diff không liên quan.
- Xem lại `git diff` và `git status` nếu có working copy. Chỉ thay file cần thiết. Không tự commit/push/merge/deploy nếu nhiệm vụ không bao gồm thao tác đó.
- Không khẳng định test pass, build thành công hoặc deploy xong nếu chưa thực hiện và xác minh.
- Báo cáo cuối: đã thay đổi gì, file liên quan, cách kiểm tra, kết quả thực tế và phần chưa kiểm chứng/rủi ro còn lại.

## 8. Duy trì tài liệu

- README.md mô tả **dự án đang có gì**: stack, kiến trúc, route, module, schema, luồng nghiệp vụ, setup và bản đồ file.
- AGENTS.md mô tả **AI phải làm việc như thế nào**: nguyên tắc, giới hạn, kiểm tra và bảo toàn dữ liệu.
- Khi có thay đổi lớn về kiến trúc, phiên bản, module, schema, route hoặc quy trình phát triển, cập nhật README cùng thay đổi nếu phù hợp.
- Khi có quy ước làm việc mới được chủ dự án thống nhất, cập nhật AGENTS.md. Không nhồi toàn bộ mã nguồn, lịch sử chat, thông tin cá nhân hoặc secret vào tài liệu.
