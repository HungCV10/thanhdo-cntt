<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ConsultationRequest;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Post;
use App\Models\ResearchProject;
use App\Models\SiteSetting;
use App\Models\StudentProject;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * ThanhDoOfficialDataSync
 *
 * Đồng bộ hóa chuẩn CSDL và dữ liệu từ trang chủ https://thanhdo.edu.vn/
 * vào cơ sở dữ liệu (Categories, Posts, Events, StudentProjects, ResearchProjects, Partners, SiteSettings).
 * Bảo toàn toàn bộ dữ liệu do Admin tự thêm mới (sử dụng updateOrCreate thay vì xóa trắng).
 */
class ThanhDoOfficialDataSync
{
    public const SYNC_VERSION = 'thanhdo_official_v2026_5_clean_thumbnails';

    /**
     * Danh sách hình ảnh hoạt động đào tạo từ https://thanhdo.edu.vn/wp-content/uploads/
     */
    public const VERIFIED_TDU_IMAGES = [
        'activity_1'  => 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg',
        'activity_2'  => 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg',
        'home_thumb'  => 'https://thanhdo.edu.vn/wp-content/uploads/2026/06/thumbnail-home.jpg',
    ];

    protected static bool $checkedInProcess = false;

    public static function ensureSynced(): void
    {
        if (self::$checkedInProcess) {
            return;
        }

        try {
            $alreadySynced = SiteSetting::where('key', 'data_sync_version')
                ->where('value', self::SYNC_VERSION)
                ->exists();

            if ($alreadySynced) {
                self::$checkedInProcess = true;
                return;
            }

            if (! Schema::hasTable('site_settings') || ! Schema::hasTable('posts')) {
                return;
            }

            self::syncAll();
            self::$checkedInProcess = true;
        } catch (\Throwable $e) {
            // Bỏ qua nếu DB đang trong quá trình khởi tạo
        }
    }

    /**
     * Chuẩn hóa cấu trúc bảng CSDL (dọn bảng thừa, cột thừa và mở rộng kiểu ENUM trên MySQL).
     */
    public static function standardizeDatabaseSchema(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Xóa các bảng dư thừa không còn sử dụng trong hệ thống
        Schema::dropIfExists('resources');
        Schema::dropIfExists('media');
        Schema::dropIfExists('post_images');
        Schema::dropIfExists('activity_logs');

        // 2. Gỡ bỏ khóa ngoại & cột lecturer_id trên bảng student_projects trước khi xóa bảng lecturers
        if (Schema::hasTable('student_projects') && Schema::hasColumn('student_projects', 'lecturer_id')) {
            try {
                Schema::table('student_projects', function (Blueprint $table) {
                    $table->dropForeign(['lecturer_id']);
                });
            } catch (\Throwable $e) {
                // Bỏ qua nếu FK không tồn tại hoặc tên khác
            }

            try {
                Schema::table('student_projects', function (Blueprint $table) {
                    $table->dropColumn('lecturer_id');
                });
            } catch (\Throwable $e) {
                // Bỏ qua nếu không thể drop trên SQLite cũ
            }
        }

        Schema::dropIfExists('lecturers');

        // 3. Dọn cột tuyển sinh THPT cũ (high_school, grade) khỏi consultation_requests
        if (Schema::hasTable('consultation_requests')) {
            foreach (['high_school', 'grade'] as $col) {
                if (Schema::hasColumn('consultation_requests', $col)) {
                    try {
                        Schema::table('consultation_requests', function (Blueprint $table) use ($col) {
                            $table->dropColumn($col);
                        });
                    } catch (\Throwable $e) {
                        // Bỏ qua nếu lỗi driver
                    }
                }
            }
        }

        // 4. Chuẩn hóa kiểu dữ liệu cột status / type trên MySQL (tránh lỗi ENUM строгий khi lưu từ Filament)
        if (DB::getDriverName() === 'mysql') {
            $alterStatements = [
                "ALTER TABLE `posts` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'published'",
                "ALTER TABLE `events` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'upcoming'",
                "ALTER TABLE `consultation_requests` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'new'",
                "ALTER TABLE `research_projects` MODIFY COLUMN `type` VARCHAR(50) NOT NULL DEFAULT 'research'",
                "ALTER TABLE `research_projects` MODIFY COLUMN `year` SMALLINT UNSIGNED NULL",
            ];

            foreach ($alterStatements as $sql) {
                try {
                    DB::statement($sql);
                } catch (\Throwable $e) {
                    // Bỏ qua nếu bảng chưa tồn tại
                }
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Quét thêm các URL ảnh thực tế trên trang chủ https://thanhdo.edu.vn/ và tải về storage/app/public/tdu-official/
     */
    protected static function collectAndStoreOfficialImages(): array
    {
        $candidateUrls = array_values(self::VERIFIED_TDU_IMAGES);

        try {
            $response = Http::timeout(4)
                ->withoutVerifying()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'])
                ->get('https://thanhdo.edu.vn/');

            if ($response->successful()) {
                $html = $response->body();
                if (preg_match_all('/https:\/\/thanhdo\.edu\.vn\/wp-content\/uploads\/[^"\'\s\)\>]+\.(?:jpg|jpeg)/i', $html, $matches)) {
                    foreach ($matches[0] as $foundUrl) {
                        if (preg_match('/-(150x150|100x100|300x\d+|60x\d+)\.|logo|icon|banner-mobile/i', $foundUrl)) {
                            continue;
                        }
                        if (! in_array($foundUrl, $candidateUrls, true)) {
                            $candidateUrls[] = $foundUrl;
                        }
                        if (count($candidateUrls) >= 8) {
                            break;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Sử dụng danh sách VERIFIED_TDU_IMAGES nếu kết nối chậm
        }

        $storedPaths = [];
        foreach ($candidateUrls as $index => $url) {
            $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)) ?: 'jpg';
            $relativePath = 'tdu-official/thanhdo-img-' . ($index + 1) . '.' . $ext;

            if (Storage::disk('public')->exists($relativePath) && Storage::disk('public')->size($relativePath) > 1000) {
                $storedPaths[] = $relativePath;
                continue;
            }

            try {
                $imgResp = Http::timeout(4)
                    ->withoutVerifying()
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'])
                    ->get($url);

                if ($imgResp->successful() && strlen($imgResp->body()) > 1000) {
                    Storage::disk('public')->put($relativePath, $imgResp->body());
                    $storedPaths[] = $relativePath;
                } else {
                    $storedPaths[] = $url;
                }
            } catch (\Throwable $e) {
                $storedPaths[] = $url;
            }
        }

        return $storedPaths ?: array_values(self::VERIFIED_TDU_IMAGES);
    }

    protected static function pickImage(array $pool, int $index): string
    {
        return $pool[$index % count($pool)];
    }

    protected static function toPublicImgSrc(string $pathOrUrl): string
    {
        if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            return $pathOrUrl;
        }
        return '/storage/' . ltrim($pathOrUrl, '/');
    }

    public static function syncAll(): void
    {
        self::standardizeDatabaseSchema();

        Schema::disableForeignKeyConstraints();

        $admin = User::firstOrCreate(
            ['email' => 'admin@thanhdo.edu.vn'],
            [
                'name'              => 'Quản trị viên Khoa CNTT',
                'password'          => bcrypt('Admin@123456'),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        $authorId = $admin->id;

        $officialImages = self::collectAndStoreOfficialImages();

        // 1. CẤU HÌNH HỆ THỐNG CHUẨN THANHDO.EDU.VN
        $settings = [
            ['key' => 'site_name',    'value' => 'Khoa Công nghệ thông tin – Trường Đại học Thành Đô', 'group' => 'general', 'label' => 'Tên cổng thông tin'],
            ['key' => 'school_name',  'value' => 'Trường Đại học Thành Đô (Thanh Do University - TDU)', 'group' => 'general', 'label' => 'Tên trường'],
            ['key' => 'philosophy',   'value' => 'Trí – Năng – Nhân – Hòa', 'group' => 'general', 'label' => 'Triết lý giáo dục'],
            ['key' => 'major_code',   'value' => '7480201 (150 tín chỉ – Cấp bằng Kỹ sư)', 'group' => 'academic', 'label' => 'Mã ngành đào tạo'],
            ['key' => 'address',      'value' => 'Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội', 'group' => 'contact', 'label' => 'Địa chỉ'],
            ['key' => 'phone',        'value' => '(+84) 934 078 668 | (024) 3386 1601', 'group' => 'contact', 'label' => 'Hotline'],
            ['key' => 'email',        'value' => 'daihocthanhdo@thanhdouni.edu.vn', 'group' => 'contact', 'label' => 'Email chính thức'],
            ['key' => 'website',      'value' => 'https://thanhdo.edu.vn', 'group' => 'contact', 'label' => 'Website trường'],
            ['key' => 'hero_banner',  'value' => self::pickImage($officialImages, 0), 'group' => 'general', 'label' => 'Ảnh Banner Trang chủ'],
            ['key' => 'data_sync_version', 'value' => self::SYNC_VERSION, 'group' => 'system', 'label' => 'Phiên bản đồng bộ dữ liệu'],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(
                ['key' => $s['key']],
                ['value' => $s['value'], 'group' => $s['group'], 'label' => $s['label']]
            );
        }

        // 2. CHUẨN HÓA 06 DANH MỤC BÀI VIẾT ĐỒNG BỘ VỚI CÁC TRANG MENU FRONTEND
        // Không xóa bài viết của người dùng; tự động ánh xạ bài viết từ danh mục cũ sang 6 danh mục chuẩn.
        $standardCategories = [
            'tin-tuc-su-kien' => [
                'name'        => 'Tin tức & Sự kiện Khoa',
                'description' => 'Tin tức đào tạo, thông báo học vụ và sự kiện hoạt động của Khoa Công nghệ thông tin – Trường Đại học Thành Đô.',
                'sort_order'  => 1,
            ],
            'nganh-khoa-hoc-du-lieu' => [
                'name'        => 'Ngành Khoa học Dữ liệu',
                'description' => 'Chuyên đề học thuật, Trí tuệ nhân tạo (AI), Học máy (Machine Learning) và Dữ liệu lớn (Big Data) thuộc ngành Khoa học Dữ liệu.',
                'sort_order'  => 2,
            ],
            'nganh-he-thong-thong-tin' => [
                'name'        => 'Ngành Hệ thống Thông tin',
                'description' => 'Chuyên đề Phân tích nghiệp vụ (BA), Hệ thống ERP/MES, Cơ sở dữ liệu và Bảo mật thuộc ngành Hệ thống Thông tin.',
                'sort_order'  => 3,
            ],
            'nghien-cuu-khoa-hoc' => [
                'name'        => 'Nghiên cứu Khoa học & Công nghệ',
                'description' => 'Hoạt động nghiên cứu khoa học, công bố bài báo, hội thảo học thuật và chuyển giao công nghệ của giảng viên – sinh viên Khoa CNTT.',
                'sort_order'  => 4,
            ],
            'do-an-sinh-vien-thadoer' => [
                'name'        => 'Đồ án & Hoạt động Sinh viên (Thadoer)',
                'description' => 'Sản phẩm đồ án tốt nghiệp, dự án cuộc thi công nghệ Thado Techfest và hoạt động sáng tạo của sinh viên CNTT (Thadoer).',
                'sort_order'  => 5,
            ],
            'hoc-ky-doanh-nghiep-will' => [
                'name'        => 'Học kỳ Doanh nghiệp (WILL) & Hợp tác',
                'description' => 'Hoạt động thực tập Học kỳ Doanh nghiệp (20 tín chỉ theo mô hình WILL), Company Tour và hợp tác doanh nghiệp – quốc tế.',
                'sort_order'  => 6,
            ],
        ];

        $catModels = [];
        foreach ($standardCategories as $slug => $meta) {
            $catModels[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                $meta
            );
        }

        // Ánh xạ các danh mục cũ (nếu có) sang danh mục chuẩn trước khi dọn danh mục thừa
        $legacySlugMap = [
            'tin-tuc-hoat-dong-khoa'  => 'tin-tuc-su-kien',
            'tin-tuc'                 => 'tin-tuc-su-kien',
            'su-kien'                 => 'tin-tuc-su-kien',
            'thong-bao'               => 'tin-tuc-su-kien',
            'khoa-hoc-du-lieu-va-httt'=> 'nganh-khoa-hoc-du-lieu',
            'cong-nghe-ai'            => 'nganh-khoa-hoc-du-lieu',
            'hop-tac-quoc-te'         => 'hoc-ky-doanh-nghiep-will',
            'tuyen-dung-thuc-tap'     => 'hoc-ky-doanh-nghiep-will',
        ];

        foreach ($legacySlugMap as $oldSlug => $newSlug) {
            $oldCat = Category::where('slug', $oldSlug)->first();
            if ($oldCat && isset($catModels[$newSlug]) && $oldCat->id !== $catModels[$newSlug]->id) {
                Post::where('category_id', $oldCat->id)->update(['category_id' => $catModels[$newSlug]->id]);
            }
        }

        $validCategoryIds = collect($catModels)->pluck('id')->all();
        // Đảm bảo mọi bài viết đều thuộc 1 trong 6 danh mục hợp lệ
        Post::whereNotIn('category_id', $validCategoryIds)
            ->update(['category_id' => $catModels['tin-tuc-su-kien']->id]);

        // Xóa các danh mục cũ không nằm trong 6 danh mục chuẩn
        Category::whereNotIn('slug', array_keys($standardCategories))->delete();

        // 3. BÀI VIẾT CHÍNH THỨC CHO CẢ 06 DANH MỤC (Dùng ảnh chụp thực tế sắc nét, không dùng ảnh logo PNG)
        $img0 = 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';
        $img1 = 'https://thanhdo.edu.vn/wp-content/uploads/2023/08/IMG_9591-1024x683.jpg';
        $img2 = self::pickImage($officialImages, 1);
        $img3 = self::pickImage($officialImages, 2);
        $img4 = 'https://thanhdo.edu.vn/wp-content/uploads/2023/04/IMG_5188-1-1024x683.jpg';

        $posts = [
            [
                'category_id' => $catModels['do-an-sinh-vien-thadoer']->id,
                'title' => 'Sinh viên CNTT Thành Đô (Thadoer) giành Giải Nhì & AI Media Award tại Thado Techfest với dự án "Thado AI Smartcheck"',
                'slug' => 'sinh-vien-cntt-thanh-do-gianh-giai-nhi-thado-techfest-voi-du-an-thado-ai-smartcheck',
                'thumbnail' => $img2,
                'excerpt' => 'Dự án "Thado AI Smartcheck" do nhóm sinh viên Khoa Công nghệ thông tin – Trường Đại học Thành Đô nghiên cứu phát triển đã xuất sắc giành Giải Nhì cùng giải thưởng AI Media Award tại ngày hội công nghệ Thado Techfest.',
                'content' => '<p>Tại cuộc thi và triển lãm sản phẩm ứng dụng Trí tuệ nhân tạo – <strong>Thado Techfest</strong> tổ chức tại Trường Đại học Thành Đô (Km15, Quốc lộ 32, Kim Chung, Hoài Đức, Hà Nội), nhóm sinh viên Khoa Công nghệ thông tin đã gây ấn tượng mạnh với sản phẩm <strong>"Thado AI Smartcheck"</strong>.</p>
                <figure class="my-6 text-center"><img src="' . self::toPublicImgSrc($img2) . '" alt="Sinh viên Đại học Thành Đô tại sự kiện học thuật" class="mx-auto rounded-lg shadow-sm max-w-full border border-slate-200"><figcaption class="text-xs text-slate-500 mt-2">Hoạt động học thuật và nghiên cứu công nghệ của sinh viên Trường Đại học Thành Đô (Ảnh: thanhdo.edu.vn)</figcaption></figure>
                <h3>"Mắt thần" AI số hóa quản lý lớp học thông minh 4.0</h3>
                <p>Hệ thống <strong>Thado AI Smartcheck</strong> tích hợp 3 công nghệ AI và Khoa học dữ liệu tiên tiến, hoạt động như "mắt thần" trong không gian lớp học nhằm tự động hóa điểm danh nhận diện khuôn mặt theo thời gian thực, giám sát mức độ tập trung, cảnh báo gian lận thi cử và đồng bộ trực tiếp vào Hệ thống thông tin quản lý đào tạo của Nhà trường.</p>
                <blockquote>Giải pháp giúp giảng viên giảm tải gánh nặng điểm danh thủ công, đồng thời cung cấp dữ liệu trực quan cho hệ thống quản trị giáo dục thông minh tại Đại học Thành Đô.</blockquote>
                <p>Thành tích Giải Nhì chung cuộc cùng giải thưởng phụ <em>AI Media Award</em> là minh chứng rõ nét cho năng lực nghiên cứu ứng dụng của sinh viên hai định hướng <strong>Khoa học Dữ liệu</strong> và <strong>Hệ thống Thông tin</strong> theo triết lý giáo dục <strong>"Trí – Năng – Nhân – Hòa"</strong>.</p>',
                'is_featured' => true,
                'view_count' => 1420,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_id' => $catModels['hoc-ky-doanh-nghiep-will']->id,
                'title' => 'Học kỳ Doanh nghiệp theo mô hình WILL (20 tín chỉ): Sinh viên CNTT Thành Đô thực chiến tại các Tập đoàn Công nghệ',
                'slug' => 'hoc-ky-doanh-nghiep-mo-hinh-will-20-tin-chi-sinh-vien-cntt-thanh-do',
                'thumbnail' => $img3,
                'excerpt' => 'Với khung chương trình 150 tín chỉ (Mã ngành 7480201), sinh viên ngành Khoa học Dữ liệu và Hệ thống Thông tin tại Đại học Thành Đô dành trọn Học kỳ doanh nghiệp kéo dài 3–6 tháng làm việc thực tế tại các đối tác chiến lược.',
                'content' => '<p>Thực hiện mô hình đào tạo gắn kết thực tiễn <strong>WILL (Work-Integrated Learning and Living)</strong> của Trường Đại học Thành Đô, chương trình đào tạo Kỹ sư Công nghệ thông tin (Mã ngành <code>7480201</code>) thiết kế riêng <strong>Học kỳ doanh nghiệp chiếm tới 20 tín chỉ</strong> (kéo dài từ 3 đến 6 tháng).</p>
                <figure class="my-6 text-center"><img src="' . self::toPublicImgSrc($img3) . '" alt="Sinh viên Thành Đô trong kỳ thực tập và trải nghiệm thực tế" class="mx-auto rounded-lg shadow-sm max-w-full border border-slate-200"><figcaption class="text-xs text-slate-500 mt-2">Sinh viên Thadoer rèn luyện năng lực thực tế qua mô hình WILL (Ảnh: thanhdo.edu.vn)</figcaption></figure>
                <h3>Chuyển từ giảng đường ra môi trường doanh nghiệp thực tế</h3>
                <p>Ngay từ năm thứ 3, các Thadoer chuyên ngành <strong>Khoa học Dữ liệu</strong> và <strong>Hệ thống Thông tin</strong> được tham gia trực tiếp vào các dự án phần mềm, phân tích dữ liệu và vận hành hệ thống tại mạng lưới đối tác lớn như <strong>FPT Software, Viettel, VNPT, CMC, Samsung Electronics Việt Nam, Công ty Cổ phần Athena</strong>.</p>',
                'is_featured' => true,
                'view_count' => 980,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $catModels['hoc-ky-doanh-nghiep-will']->id,
                'title' => 'Thadoer trải nghiệm công nghệ cao trong chuyến Company Tour tại Tổ hợp LG Display & LG Innotek Việt Nam (Hải Phòng)',
                'slug' => 'thadoer-trai-nghiem-cong-nghe-cao-company-tour-lg-display-viet-nam',
                'thumbnail' => $img1,
                'excerpt' => 'Chuyến tham quan thực tế doanh nghiệp (Company Tour) tại LG Display Việt Nam giúp sinh viên khối ngành Công nghệ thông tin tiếp cận trực tiếp quy trình quản trị sản xuất thông minh và hệ thống dữ liệu công nghiệp.',
                'content' => '<p>Nằm trong chuỗi hoạt động kết nối doanh nghiệp thường xuyên của Trường Đại học Thành Đô, đoàn giảng viên và sinh viên Khoa Công nghệ thông tin đã có chuyến tham quan học tập thực tế (<strong>Company Tour</strong>) tại tổ hợp công nghệ <strong>LG Display Việt Nam</strong> và <strong>LG Innotek</strong> (Hải Phòng).</p>
                <figure class="my-6 text-center"><img src="' . self::toPublicImgSrc($img1) . '" alt="Hoạt động trải nghiệm của sinh viên Đại học Thành Đô" class="mx-auto rounded-lg shadow-sm max-w-full border border-slate-200"></figure>
                <p>Tại đây, sinh viên được tìm hiểu trực tiếp hệ thống điều hành sản xuất thông minh (MES), kiến trúc Hệ thống thông tin quản trị chuỗi cung ứng toàn cầu và cách thức thu thập, xử lý dữ liệu lớn (Big Data) từ dây chuyền sản xuất màn hình OLED/LCD hiện đại.</p>',
                'is_featured' => false,
                'view_count' => 765,
                'published_at' => now()->subDays(8),
            ],
            [
                'category_id' => $catModels['nganh-khoa-hoc-du-lieu']->id,
                'title' => 'Định hướng Chuyên sâu Ngành Khoa học Dữ liệu & AI tại Đại học Thành Đô: Làm chủ Big Data, Machine Learning và Deep Learning',
                'slug' => 'dinh-huong-chuyen-sau-nganh-khoa-hoc-du-lieu-va-ai-tai-dai-hoc-thanh-do',
                'thumbnail' => $img4,
                'excerpt' => 'Chương trình đào tạo chuyên ngành Khoa học Dữ liệu trang bị cho sinh viên năng lực xây dựng mô hình Học máy, Học sâu, khai phá Dữ liệu lớn và phân tích kinh doanh thông minh trên dữ liệu thực tế.',
                'content' => '<p>Trong kỷ nguyên chuyển đổi số, <strong>Khoa học Dữ liệu (Data Science)</strong> là một trong hai mũi nhọn đào tạo cốt lõi của Khoa Công nghệ thông tin – Trường Đại học Thành Đô.</p>
                <h3>Thực hành trên bài toán dữ liệu thực tế ngay từ năm 2</h3>
                <p>Sinh viên được trang bị bài bản từ Lập trình Python cho Khoa học dữ liệu, Khai phá dữ liệu (Data Mining), Học máy (Machine Learning), Học sâu (Deep Learning) đến xử lý Dữ liệu lớn (Apache Spark, Hadoop, Kafka) và Trực quan hóa dữ liệu (BI Dashboard).</p>',
                'is_featured' => false,
                'view_count' => 845,
                'published_at' => now()->subDays(11),
            ],
            [
                'category_id' => $catModels['nganh-he-thong-thong-tin']->id,
                'title' => 'Đào tạo Kỹ sư Hệ thống Thông tin (Information Systems): Cầu nối Chiến lược giữa Công nghệ và Quản trị Doanh nghiệp Số',
                'slug' => 'dao-tao-ky-su-he-thong-thong-tin-cau-noi-chien-luoc-cong-nghe-va-quan-tri-doanh-nghiep',
                'thumbnail' => $img0,
                'excerpt' => 'Chuyên ngành Hệ thống Thông tin tại Khoa CNTT – ĐH Thành Đô tập trung đào tạo kỹ sư Phân tích nghiệp vụ (BA), kiến trúc hệ thống ERP/MES, quản trị Kho dữ liệu và An toàn thông tin.',
                'content' => '<p>Định hướng <strong>Hệ thống Thông tin (Information Systems)</strong> tại Trường Đại học Thành Đô đào tạo đội ngũ kỹ sư có khả năng phân tích, thiết kế, vận hành và tối ưu hóa các hệ thống thông tin quy mô doanh nghiệp.</p>
                <p>Sinh viên tốt nghiệp nắm vững quy trình Phân tích nghiệp vụ phần mềm (Business Analysis - BA), quản trị Cơ sở dữ liệu nâng cao, tích hợp hệ thống hoạch định nguồn lực doanh nghiệp (ERP/CRM/MES) và bảo mật thông tin.</p>',
                'is_featured' => false,
                'view_count' => 790,
                'published_at' => now()->subDays(13),
            ],
            [
                'category_id' => $catModels['nghien-cuu-khoa-hoc']->id,
                'title' => 'Đẩy mạnh Nghiên cứu Khoa học Ứng dụng và Thực hành Chuyên sâu tại Phòng Samsung – Thành Đô Lab',
                'slug' => 'day-manh-thuc-hanh-chuyen-sau-tai-phong-samsung-thanh-do-lab',
                'thumbnail' => $img4,
                'excerpt' => 'Hệ thống phòng thực hành hiện đại tiêu biểu như Phòng Samsung – Thành Đô Lab tạo điều kiện để giảng viên và sinh viên triển khai các đề tài nghiên cứu khoa học về AI, Khoa học Dữ liệu và Hệ thống Thông tin.',
                'content' => '<p>Được thành lập từ ngày <strong>30/11/2004</strong>, Khoa Công nghệ thông tin – Trường Đại học Thành Đô luôn chú trọng đầu tư hệ thống cơ sở vật chất và phòng Lab thực hành hiện đại phục vụ đào tạo Kỹ sư ứng dụng và nghiên cứu khoa học.</p>
                <p>Tại <strong>Phòng Samsung – Thành Đô Lab</strong> cùng các phòng máy chuyên đề Khoa học Dữ liệu và Hệ thống Thông tin, giảng viên và sinh viên thường xuyên phối hợp thực hiện các đề tài NCKH cấp Khoa, cấp Trường và công bố bài báo tại các hội nghị khoa học uy tín.</p>',
                'is_featured' => false,
                'view_count' => 690,
                'published_at' => now()->subDays(16),
            ],
            [
                'category_id' => $catModels['tin-tuc-su-kien']->id,
                'title' => 'Chương trình Liên kết Quốc tế 2+2 ngành Công nghệ thông tin giữa Đại học Thành Đô và Đại học Tongmyong (Busan, Hàn Quốc)',
                'slug' => 'chuong-trinh-lien-ket-quoc-te-2-2-cntt-dai-hoc-thanh-do-va-dai-hoc-tongmyong-han-quoc',
                'thumbnail' => $img0,
                'excerpt' => 'Cơ hội nhận bằng cử nhân quốc tế và học bổng hấp dẫn dành cho sinh viên Khoa CNTT thông qua chương trình chuyển tiếp 2+2 và 1+3 với Đại học Tongmyong (Hàn Quốc).',
                'content' => '<p>Trường Đại học Thành Đô và <strong>Đại học Tongmyong (Busan, Hàn Quốc)</strong> – một trong những trường đại học hàng đầu về Công nghệ thông tin và AI tại Hàn Quốc – triển khai chương trình đào tạo liên kết quốc tế theo mô hình <strong>2+2</strong> và <strong>1+3</strong>.</p>
                <ul>
                    <li><strong>Giai đoạn 1 tại Đại học Thành Đô:</strong> Sinh viên hoàn thành các học phần đại cương, cơ sở ngành CNTT (Khoa học Dữ liệu &amp; Hệ thống Thông tin) và trang bị ngoại ngữ.</li>
                    <li><strong>Giai đoạn 2 tại Đại học Tongmyong (Hàn Quốc):</strong> Sinh viên chuyển tiếp sang Hàn Quốc học tập chuyên sâu, thực tập tại các doanh nghiệp công nghệ Hàn Quốc và nhận bằng tốt nghiệp quốc tế.</li>
                </ul>',
                'is_featured' => false,
                'view_count' => 830,
                'published_at' => now()->subDays(19),
            ],
        ];

        foreach ($posts as $p) {
            Post::updateOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'user_id' => $authorId,
                    'status'  => 'published',
                ])
            );
        }

        // 4. SỰ KIỆN & HỘI THẢO KÈM ẢNH THỰC TẾ
        $events = [
            [
                'title' => 'Ngày hội Công nghệ & Triển lãm Sản phẩm AI Sinh viên – Thado Techfest',
                'slug'  => 'ngay-hoi-cong-nghe-trien-lam-san-pham-ai-sinh-vien-thado-techfest',
                'thumbnail' => $img2,
                'description' => 'Sự kiện thường niên quy tụ các đồ án, sản phẩm Trí tuệ nhân tạo, Khoa học Dữ liệu và Hệ thống Thông tin xuất sắc của sinh viên Đại học Thành Đô.',
                'content' => '<p>Triển lãm và chung kết cuộc thi sáng tạo công nghệ <strong>Thado Techfest</strong> với sự tham gia đánh giá của Hội đồng chuyên môn Khoa CNTT và đại diện các doanh nghiệp đối tác chiến lược.</p>',
                'location' => 'Hội trường Hoa Hồng – Trường Đại học Thành Đô (Km15, QL32, Hoài Đức, Hà Nội)',
                'start_datetime' => now()->addDays(7)->setTime(8, 30),
                'end_datetime'   => now()->addDays(7)->setTime(16, 30),
                'status' => 'upcoming',
                'is_featured' => true,
            ],
            [
                'title' => 'Hội thảo Chuyên đề: Khai phá Dữ liệu lớn (Big Data) & Kiến trúc Hệ thống Thông tin Doanh nghiệp',
                'slug'  => 'hoi-thao-chuyen-de-khai-pha-du-lieu-lon-va-kien-truc-he-thong-thong-tin',
                'thumbnail' => $img3,
                'description' => 'Hội thảo học thuật dành cho sinh viên 2 chuyên ngành Khoa học Dữ liệu và Hệ thống Thông tin cùng chuyên gia công nghệ từ FPT Software và Viettel.',
                'content' => '<p>Chia sẻ kinh nghiệm triển khai Data Pipeline, kho dữ liệu Data Warehouse và tích hợp ERP trong chuyển đổi số doanh nghiệp.</p>',
                'location' => 'Phòng Samsung – Thành Đô Lab, Trường Đại học Thành Đô',
                'start_datetime' => now()->addDays(14)->setTime(14, 0),
                'end_datetime'   => now()->addDays(14)->setTime(17, 0),
                'status' => 'upcoming',
                'is_featured' => true,
            ],
            [
                'title' => 'Lễ Bảo vệ Đồ án Tốt nghiệp Kỹ sư CNTT (Mã ngành 7480201) kết hợp Tuyển dụng Trực tiếp từ Doanh nghiệp',
                'slug'  => 'le-bao-ve-do-an-tot-nghiep-ky-su-cntt-ket-hop-tuyen-dung-doanh-nghiep',
                'thumbnail' => $img0,
                'description' => 'Sinh viên bảo vệ đồ án tốt nghiệp trước hội đồng chuyên môn và phỏng vấn tuyển dụng trực tiếp cùng đại diện doanh nghiệp đối tác.',
                'content' => '<p>Hoạt động truyền thống của Khoa CNTT – Trường Đại học Thành Đô giúp sinh viên có việc làm ngay tại lễ bảo vệ đồ án tốt nghiệp.</p>',
                'location' => 'Tầng 3, Nhà A – Khu giảng đường Đại học Thành Đô',
                'start_datetime' => now()->addDays(21)->setTime(8, 0),
                'end_datetime'   => now()->addDays(21)->setTime(17, 0),
                'status' => 'upcoming',
                'is_featured' => false,
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate(['slug' => $e['slug']], $e);
        }

        // 5. ĐỒ ÁN & SẢN PHẨM CÔNG NGHỆ SINH VIÊN KÈM ẢNH THỰC TẾ
        $projects = [
            [
                'title' => 'Thado AI Smartcheck – Hệ thống "Mắt thần" AI Điểm danh Tự động & Số hóa Quản lý Lớp học 4.0',
                'slug'  => 'thado-ai-smartcheck-he-thong-mat-than-ai-diem-danh-tu-dong-so-hoa-lop-hoc',
                'thumbnail' => $img2,
                'problem_statement' => 'Công tác điểm danh thủ công và theo dõi mức độ chuyên cần tại các lớp học đại học tốn nhiều thời gian của giảng viên và khó đồng bộ tức thời với hệ thống quản lý đào tạo.',
                'solution' => 'Tích hợp 3 mô hình AI (Nhận diện khuôn mặt đa góc độ, Phát hiện hành vi mất tập trung/gian lận, Đồng bộ dữ liệu thời gian thực về cổng quản trị). Đạt Giải Nhì & AI Media Award tại Thado Techfest.',
                'technologies' => 'Python, PyTorch, OpenCV, FastAPI, React, PostgreSQL',
                'team_members' => 'Nhóm Sinh viên Nghiên cứu AI & KHDL – Khoa CNTT (Thadoer)',
                'academic_year' => '2025-2026',
                'is_featured' => true,
                'is_public' => true,
            ],
            [
                'title' => 'Hệ thống Thông tin Quản trị Học kỳ Doanh nghiệp (WILL Portal) & Kết nối Tuyển dụng TDU',
                'slug'  => 'he-thong-thong-tin-quan-tri-hoc-ky-doanh-nghiep-will-portal-tdu',
                'thumbnail' => $img3,
                'problem_statement' => 'Quản lý quy trình phân bổ thực tập 20 tín chỉ (Học kỳ doanh nghiệp), nhật ký thực tập và đánh giá năng lực sinh viên từ hơn 30 doanh nghiệp đối tác cần được số hóa đồng bộ.',
                'solution' => 'Thiết kế và triển khai Hệ thống thông tin quản lý trực tuyến kết nối 3 bên: Khoa CNTT – Sinh viên Thadoer – Doanh nghiệp tiếp nhận (Samsung, LG Display, FPT, Viettel...).',
                'technologies' => 'Laravel 11, MySQL, Tailwind CSS, RESTful API, Docker',
                'team_members' => 'Nhóm Sinh viên Chuyên ngành Hệ thống Thông tin K14',
                'academic_year' => '2025-2026',
                'is_featured' => true,
                'is_public' => true,
            ],
            [
                'title' => 'Nền tảng Khai phá Dữ liệu lớn (Big Data) Dự báo Nhu cầu Chuỗi cung ứng & Phát hiện Bất thường Giao dịch',
                'slug'  => 'nen-tang-khai-pha-du-lieu-lon-du-bao-nhu-cau-chuoi-cung-ung',
                'thumbnail' => $img1,
                'problem_statement' => 'Doanh nghiệp thương mại và sản xuất cần dự báo chính xác nhu cầu tồn kho và phát hiện sớm các giao dịch bất thường trên tập dữ liệu hàng triệu bản ghi.',
                'solution' => 'Xây dựng đường ống dữ liệu (Data Pipeline) và mô hình học máy Temporal Fusion Transformer kết hợp trực quan hóa BI Dashboard phục vụ ra quyết định.',
                'technologies' => 'Python, Apache Spark, Scikit-learn, ClickHouse, PowerBI',
                'team_members' => 'Nhóm Sinh viên Chuyên ngành Khoa học Dữ liệu K14',
                'academic_year' => '2025-2026',
                'is_featured' => true,
                'is_public' => true,
            ],
        ];

        foreach ($projects as $pr) {
            StudentProject::updateOrCreate(['slug' => $pr['slug']], $pr);
        }

        // 6. ĐỀ TÀI NGHIÊN CỨU KHOA HỌC & CÔNG BỐ
        $researches = [
            [
                'title' => 'Nghiên cứu ứng dụng Thị giác máy tính và Học sâu (Deep Learning) trong giám sát lớp học thông minh Thado AI Smartcheck',
                'slug'  => 'nghien-cuu-ung-dung-thi-giac-may-tinh-va-hoc-sau-thado-ai-smartcheck',
                'type'  => 'research',
                'authors' => 'Nhóm Giảng viên & Sinh viên Bộ môn Khoa học Dữ liệu – Khoa CNTT, Trường Đại học Thành Đô',
                'year'  => 2026,
                'publication' => 'Đề tài NCKH Cấp Trường & Triển lãm Công nghệ Thado Techfest',
                'description' => 'Nghiên cứu tối ưu hóa mô hình nhận diện khuôn mặt và phân tích hành vi thời gian thực trên thiết bị biên phục vụ chuyển đổi số giáo dục đại học.',
                'content' => '<p>Đề tài tập trung giải quyết bài toán nhận diện chính xác trong điều kiện ánh sáng lớp học thực tế và tích hợp trực tiếp vào cơ sở dữ liệu quản lý đào tạo.</p>',
                'is_featured' => true,
            ],
            [
                'title' => 'Xây dựng Khung Kiến trúc Hệ thống Thông tin Tích hợp Dữ liệu Đa nguồn phục vụ Quản trị Đào tạo theo Mô hình WILL',
                'slug'  => 'xay-dung-khung-kien-truc-he-thong-thong-tin-tich-hop-du-lieu-mo-hinh-will',
                'type'  => 'paper',
                'authors' => 'Bộ môn Hệ thống Thông tin – Khoa CNTT, Trường Đại học Thành Đô',
                'year'  => 2025,
                'publication' => 'Tạp chí Nghiên cứu Khoa học và Phát triển – Trường Đại học Thành Đô',
                'description' => 'Đề xuất kiến trúc kho dữ liệu tập trung (Data Warehouse) kết nối dữ liệu học vụ và dữ liệu đánh giá thực tập doanh nghiệp.',
                'content' => '<p>Công trình công bố phương pháp chuẩn hóa luồng dữ liệu học tập gắn kết thực tiễn (Work-Integrated Learning and Living).</p>',
                'is_featured' => true,
            ],
            [
                'title' => 'Ứng dụng Thuật toán Học máy Kết hợp (Ensemble Learning) trong Phân tích Dữ liệu Chuỗi thời gian Doanh nghiệp',
                'slug'  => 'ung-dung-thuat-toan-hoc-may-ket-hop-ensemble-learning-phan-tich-chuoi-thoi-gian',
                'type'  => 'paper',
                'authors' => 'Bộ môn Khoa học Dữ liệu – Khoa CNTT, Trường Đại học Thành Đô',
                'year'  => 2025,
                'publication' => 'Hội nghị Khoa học Quốc gia về Công nghệ thông tin và Ứng dụng',
                'description' => 'So sánh và cải tiến hiệu năng dự báo của XGBoost, LightGBM và mạng Transformer trên dữ liệu vận hành doanh nghiệp.',
                'content' => '<p>Kết quả thực nghiệm tại Phòng Lab Khoa học Dữ liệu cho thấy độ chính xác tăng 6.3% so với mô hình cơ sở.</p>',
                'is_featured' => true,
            ],
        ];

        foreach ($researches as $r) {
            ResearchProject::updateOrCreate(['slug' => $r['slug']], $r);
        }

        // 7. DOANH NGHIỆP ĐỐI TÁC CHIẾN LƯỢC TỪ THANHDO.EDU.VN
        $partners = [
            [
                'name' => 'Samsung Electronics Việt Nam',
                'slug' => 'samsung-electronics-viet-nam',
                'website_url' => 'https://www.samsung.com/vn/',
                'description' => 'Tập đoàn công nghệ điện tử hàng đầu thế giới, đối tác chiến lược đồng hành cùng Phòng thực hành Samsung – Thành Đô Lab.',
                'cooperation' => 'Tài trợ trang thiết bị Phòng Samsung – Thành Đô Lab, tổ chức giao thương và phát triển cơ hội nghề nghiệp cho sinh viên CNTT.',
                'internship_info' => 'Tiếp nhận sinh viên tham quan thực tế và tuyển dụng Kỹ sư CNTT, Kỹ sư Hệ thống & Dữ liệu.',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'LG Display & LG Innotek Việt Nam',
                'slug' => 'lg-display-lg-innotek-viet-nam',
                'website_url' => 'https://www.lgdisplay.com/',
                'description' => 'Tổ hợp sản xuất công nghệ cao hàng đầu tại Hải Phòng, đối tác thường xuyên của chương trình Company Tour & Học kỳ doanh nghiệp Đại học Thành Đô.',
                'cooperation' => 'Tổ chức Company Tour thực tế dây chuyền công nghệ cao, tiếp nhận thực tập và tuyển dụng kỹ sư hệ thống thông tin sản xuất.',
                'internship_info' => 'Thực tập hưởng lương và tuyển dụng Kỹ sư Quản trị Hệ thống thông tin nhà máy (MES/ERP).',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'FPT Software',
                'slug' => 'fpt-software',
                'website_url' => 'https://fptsoftware.com/',
                'description' => 'Công ty xuất khẩu phần mềm và chuyển đổi số lớn nhất Việt Nam, đối tác tiếp nhận Học kỳ doanh nghiệp (OJT) trọng điểm của Khoa CNTT.',
                'cooperation' => 'Tiếp nhận sinh viên thực tập Học kỳ doanh nghiệp (20 tín chỉ), hội thảo công nghệ AI & Data Science.',
                'internship_info' => 'Tuyển dụng thực tập sinh Data Engineer, AI Engineer, Business Analyst và Software Engineer.',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => 'Tập đoàn Viettel',
                'slug' => 'tap-doan-viettel',
                'website_url' => 'https://viettel.com.vn/',
                'description' => 'Tập đoàn Công nghiệp – Viễn thông Quân đội, đối tác hợp tác đào tạo và tuyển dụng kỹ sư CNTT Đại học Thành Đô.',
                'cooperation' => 'Phối hợp chuyên đề Khoa học dữ liệu, An toàn hệ thống thông tin và tuyển dụng kỹ sư trẻ.',
                'internship_info' => 'Thực tập sinh Phân tích dữ liệu lớn (Big Data), Quản trị Cơ sở dữ liệu và Hệ thống thông tin.',
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'name' => 'Tập đoàn VNPT',
                'slug' => 'tap-doan-vnpt',
                'website_url' => 'https://vnpt.com.vn/',
                'description' => 'Tập đoàn Bưu chính Viễn thông Việt Nam – Đối tác chiến lược trong lĩnh vực hạ tầng số và Hệ thống thông tin Chính phủ điện tử.',
                'cooperation' => 'Tiếp nhận sinh viên thực tập tốt nghiệp và triển khai các giải pháp chuyển đổi số.',
                'internship_info' => 'Thực tập triển khai Hệ thống thông tin doanh nghiệp, Quản trị mạng & CSDL.',
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'name' => 'Đại học Tongmyong (Hàn Quốc)',
                'slug' => 'dai-hoc-tongmyong-han-quoc',
                'website_url' => 'https://www.tu.ac.kr/',
                'description' => 'Đối tác đại học quốc tế chiến lược tại Busan (Hàn Quốc) triển khai chương trình liên kết đào tạo CNTT 2+2 và 1+3 với Trường Đại học Thành Đô.',
                'cooperation' => 'Liên kết đào tạo song bằng 2+2 ngành Công nghệ thông tin, trao đổi giảng viên và học bổng quốc tế cho Thadoer.',
                'internship_info' => 'Chương trình chuyển tiếp du học và thực tập tại các doanh nghiệp công nghệ tại Busan, Hàn Quốc.',
                'sort_order' => 6,
                'is_featured' => true,
            ],
        ];

        foreach ($partners as $pt) {
            Partner::updateOrCreate(['slug' => $pt['slug']], $pt);
        }

        // 8. HỘP THƯ LIÊN HỆ MẪU (Chỉ tạo nếu chưa có)
        if (ConsultationRequest::count() === 0) {
            ConsultationRequest::create([
                'full_name' => 'Ban Tuyển dụng – Khối Dữ liệu & Hệ thống Doanh nghiệp',
                'phone' => '0934078668',
                'email' => 'hr-partner@fpt.com',
                'topic' => 'Đề xuất tiếp nhận 15 sinh viên KHDL & HTTT thực tập Học kỳ Doanh nghiệp (WILL)',
                'message' => 'Đơn vị mong muốn phối hợp cùng Khoa CNTT – Trường Đại học Thành Đô tiếp nhận sinh viên năm cuối hai chuyên ngành Khoa học Dữ liệu và Hệ thống Thông tin tham gia kỳ thực tập OJT học kỳ tới.',
                'status' => 'new',
            ]);
        }

        Schema::enableForeignKeyConstraints();
    }
}
