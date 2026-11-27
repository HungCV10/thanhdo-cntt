<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\StudentProjectController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;

/*
|--------------------------------------------------------------------------
| Web Routes – THANH DO IT
|--------------------------------------------------------------------------
| Toàn bộ URL công khai của website được định nghĩa ở đây.
| Trang /admin do Filament tự quản lý (xem AdminPanelProvider).
*/

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// Giới thiệu ngành CNTT
Route::get('/gioi-thieu', function () {
    return view('pages.about.index');
})->name('about');

// Chương trình đào tạo
Route::get('/chuong-trinh-dao-tao', function () {
    $curriculumPosts = \App\Models\Post::with(['category', 'author'])
        ->published()
        ->whereHas('category', fn ($q) => $q->whereIn('slug', [
            'nganh-khoa-hoc-du-lieu',
            'nganh-he-thong-thong-tin',
            'khoa-hoc-du-lieu-va-httt',
        ]))
        ->latest('published_at')
        ->paginate(3)
        ->withQueryString();

    return view('pages.curriculum.index', compact('curriculumPosts'));
})->name('curriculum');

// Tin tức & Sự kiện
Route::get('/tin-tuc', [PostController::class, 'index'])->name('posts.index');
Route::get('/tin-tuc/danh-muc/{slug}', [PostController::class, 'byCategory'])->name('posts.category');
Route::get('/tin-tuc/{slug}', [PostController::class, 'show'])->name('posts.show');

// Sự kiện
Route::get('/su-kien', [EventController::class, 'index'])->name('events.index');
Route::get('/su-kien/{slug}', [EventController::class, 'show'])->name('events.show');

// Sinh viên & Dự án
Route::get('/du-an-sinh-vien', [StudentProjectController::class, 'index'])->name('projects.index');
Route::get('/du-an-sinh-vien/{slug}', [StudentProjectController::class, 'show'])->name('projects.show');

// Nghiên cứu khoa học
Route::get('/nghien-cuu', [ResearchController::class, 'index'])->name('research.index');
Route::get('/nghien-cuu/{slug}', [ResearchController::class, 'show'])->name('research.show');

// Doanh nghiệp & Việc làm
Route::get('/doanh-nghiep', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/doanh-nghiep/{slug}', [PartnerController::class, 'show'])->name('partners.show');

// Liên hệ & Hợp tác Khoa CNTT
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store')
     ->middleware('throttle:5,1'); // Chống spam: tối đa 5 lần/phút/IP

// File Word (.docx) mẫu của Giảng viên để Admin tải về test tính năng Import bài viết
Route::get('/samples/bai-viet-giang-vien-khdl.docx', function () {
    $sampleDir = storage_path('app/samples');
    if (! is_dir($sampleDir)) {
        @mkdir($sampleDir, 0777, true);
    }
    $tempFile = $sampleDir . '/bai-viet-giang-vien-khdl.docx';

    $zip = new \ZipArchive();
    $zip->open($tempFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>');

    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>');

    $zip->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
</Relationships>');

    $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:body>
        <w:p>
            <w:pPr><w:pStyle w:val="Heading1"/></w:pPr>
            <w:r><w:rPr><w:b/></w:rPr><w:t>Ứng dụng Học sâu và Phân tích Dữ liệu lớn trong Dự báo Chuỗi cung ứng tại Khoa CNTT – ĐH Thành Đô</w:t></w:r>
        </w:p>
        <w:p>
            <w:pPr><w:shd w:val="clear" w:fill="EFF6FF"/></w:pPr>
            <w:r><w:rPr><w:b/><w:color w:val="003876"/></w:rPr><w:t>Tóm tắt chuyên đề của Giảng viên ngành Khoa học Dữ liệu: </w:t></w:r>
            <w:r><w:t>Bài viết trình bày kết quả nghiên cứu thực nghiệm của nhóm giảng viên và sinh viên ngành Khoa học Dữ liệu (Trường Đại học Thành Đô) trong việc kết hợp mô hình Transformer và dữ liệu ERP doanh nghiệp.</w:t></w:r>
        </w:p>
        <w:p>
            <w:pPr><w:pStyle w:val="Heading2"/></w:pPr>
            <w:r><w:rPr><w:b/></w:rPr><w:t>1. Bối cảnh bài toán thực tế tại Doanh nghiệp đối tác</w:t></w:r>
        </w:p>
        <w:p>
            <w:pPr><w:jc w:val="both"/></w:pPr>
            <w:r><w:t>Thông qua chương trình Học kỳ Doanh nghiệp, sinh viên hai ngành Khoa học Dữ liệu và Hệ thống Thông tin đã tiếp cận tập dữ liệu vận hành thực tế gồm hơn 2,4 triệu bản ghi giao dịch kho vận.</w:t></w:r>
        </w:p>
        <w:p>
            <w:pPr><w:pStyle w:val="Heading2"/></w:pPr>
            <w:r><w:rPr><w:b/></w:rPr><w:t>2. Bảng kết quả thực nghiệm mô hình tại Phòng Lab Khoa học Dữ liệu</w:t></w:r>
        </w:p>
        <w:tbl>
            <w:tr>
                <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Mô hình Thuật toán</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Độ chính xác (Accuracy)</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Thời gian suy luận</w:t></w:r></w:p></w:tc>
            </w:tr>
            <w:tr>
                <w:tc><w:p><w:r><w:t>XGBoost Baseline</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:t>88.4%</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:t>12ms / lô dữ liệu</w:t></w:r></w:p></w:tc>
            </w:tr>
            <w:tr>
                <w:tc><w:p><w:r><w:t>Temporal Fusion Transformer (KHDL-TDU)</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:rPr><w:b/><w:color w:val="F37021"/></w:rPr><w:t>94.7%</w:t></w:r></w:p></w:tc>
                <w:tc><w:p><w:r><w:t>18ms / lô dữ liệu</w:t></w:r></w:p></w:tc>
            </w:tr>
        </w:tbl>
        <w:p>
            <w:pPr><w:shd w:val="clear" w:fill="FFF7ED"/></w:pPr>
            <w:r><w:rPr><w:i/><w:color w:val="C2410C"/></w:rPr><w:t>Ghi chú: Toàn bộ định dạng khung màu, bảng biểu và các cấp tiêu đề trong file Word này được hệ thống tự động nhận diện và giữ nguyên bố cục khi Admin bấm Import.</w:t></w:r>
        </w:p>
    </w:body>
</w:document>');

    $zip->close();

    $bytes = file_get_contents($tempFile);

    return response($bytes, 200, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'Content-Disposition' => 'attachment; filename="bai-viet-giang-vien-khdl.docx"',
    ]);
})->name('samples.docx');

// Sitemap XML tự động cho SEO
Route::get('/sitemap.xml', function () {
    $posts = \App\Models\Post::published()->latest('published_at')->get();
    $projects = \App\Models\StudentProject::public()->get();

    return response()->view('pages.sitemap', compact('posts', 'projects'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
