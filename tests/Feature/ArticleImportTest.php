<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Category;
use App\Models\Post;
use App\Services\DocumentArticleImporter;
use App\Services\Documents\ArticleSanitizer;
use App\Services\Documents\ImportDraft;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use ZipArchive;

class ArticleImportTest extends TestCase
{
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
    }

    private function upload(string $name, string $data): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $data);
    }

    public function test_html_preserves_content_and_filters_formatting(): void
    {
        $html = '<h1>Bản tin</h1><style>p { color: red }</style><p style="color: red" id="external">Tin <strong>mới</strong></p>'
            .'<img src="data:image/png;base64,'.self::PNG.'"><a href="https://example.org">Link</a>';
        $article = app(DocumentArticleImporter::class)->import($this->upload('news.html', $html), 'standard');
        $this->assertSame('Bản tin', $article['title']);
        foreach (['data-imported-layout="standard"', '<strong>mới</strong>', 'https://example.org', $article['thumbnail']] as $expected) {
            $this->assertStringContainsString($expected, $article['content']);
        }
        foreach (['<style', 'style=', 'external', 'data:image'] as $removed) {
            $this->assertStringNotContainsString($removed, $article['content']);
        }
        Storage::disk('public')->assertExists($article['thumbnail']);
    }

    public function test_markdown_strips_raw_html_and_keeps_markdown(): void
    {
        $file = $this->upload('article.md', "# Khoa\n\n**Tin tức** <span>và sự kiện</span>");
        $article = app(DocumentArticleImporter::class)->import($file);
        $this->assertSame('Khoa', $article['title']);
        $this->assertStringContainsString('<strong>Tin tức</strong>', $article['content']);
        $this->assertStringNotContainsString('<span>', $article['content']);
    }

    public function test_word_styles_are_limited_to_simple_formatting(): void
    {
        $html = app(ArticleSanitizer::class)->clean('<p style="text-align:center;color:#003876;position:fixed">Word</p>', true);
        $this->assertStringContainsString('text-align:center', $html);
        $this->assertStringContainsString('color:#003876', $html);
        $this->assertStringNotContainsString('position', $html);
    }

    public function test_text_size_limit_is_enforced(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(DocumentArticleImporter::class)->import($this->upload('large.md', str_repeat('a', 2097153)));
    }

    public static function invalidFiles(): array
    {
        return [
            ['empty.docx', ''],
            ['renamed.docx', 'Plain text'],
            ['unsupported.csv', 'a,b'],
            ['empty.md', '# Heading only'],
            ['empty.html', '<h1>Heading only</h1>'],
            ['image.html', '<p>News</p><img src="data:image/png;base64,'.self::PNG.'"><img src="data:image/png;base64,QUJD">'],
            ['image.html', '<img src="data:image/svg+xml;base64,QUJD">'],
        ];
    }

    #[DataProvider('invalidFiles')]
    public function test_invalid_documents_do_not_leave_images(string $name, string $data): void
    {
        $this->expectException(InvalidArgumentException::class);
        try {
            app(DocumentArticleImporter::class)->import($this->upload($name, $data));
        } finally {
            $this->assertSame([], Storage::disk('public')->allFiles());
        }
    }

    private function word(array $extra = []): UploadedFile
    {
        $path = Storage::disk('local')->path('sample.docx');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        foreach ($extra + [
            '[Content_Types].xml' => '<Types><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>',
            'word/document.xml' => '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><w:body>
                <w:p><w:r><w:t>Tin khoa</w:t></w:r></w:p>
                <w:p><w:r><w:t>Giới thiệu</w:t></w:r></w:p>
                <w:p><w:r><w:drawing><a:blip r:embed="r1"/></w:drawing></w:r></w:p>
                <w:tbl><w:tr><w:tc><w:p><w:r><w:t>Học kỳ</w:t></w:r></w:p></w:tc></w:tr></w:tbl>
                </w:body></w:document>',
            'word/_rels/document.xml.rels' => '<Relationships><Relationship Id="r1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/image.png"/></Relationships>',
            'word/media/image.png' => base64_decode(self::PNG),
        ] as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();

        return new UploadedFile($path, 'sample.docx', test: true);
    }

    public function test_word_with_table_and_image(): void
    {
        $article = app(DocumentArticleImporter::class)->import($this->word());
        $this->assertSame('Tin khoa', $article['title']);
        $this->assertMatchesRegularExpression('~Giới thiệu.*<img.*<table.*Học kỳ~s', $article['content']);
        Storage::disk('public')->assertExists($article['thumbnail']);
    }

    private function wordBody(string $body): string
    {
        return '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"><w:body>'.$body.'</w:body></w:document>';
    }

    private function drawing(string $id, string $alt): string
    {
        return '<w:drawing><wp:inline><wp:docPr id="1" name="Picture" descr="'.$alt.'"/><a:graphic><a:graphicData><a:blip r:embed="'.$id.'"/></a:graphicData></a:graphic></wp:inline></w:drawing>';
    }

    private function png(int $width, int $height): string
    {
        $chunk = static fn (string $type, string $data): string => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        $pixels = str_repeat("\0".str_repeat("\x80", $width * 3), $height);

        return "\x89PNG\r\n\x1a\n".$chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0))
            .$chunk('IDAT', gzcompress($pixels)).$chunk('IEND', '');
    }

    public function test_word_styles_and_inline_images_keep_document_order(): void
    {
        $body = '<w:p><w:r><w:t>TRƯỜNG ĐẠI HỌC THÀNH ĐÔ</w:t></w:r></w:p>'
            .'<w:p><w:pPr><w:pStyle w:val="TDU_Title"/></w:pPr><w:r><w:t>Hội thảo </w:t><w:t>khoa học</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Đoạn giới thiệu đủ dài về chương trình nghiên cứu khoa học của sinh viên.</w:t></w:r></w:p>'
            .'<w:p><w:pPr><w:pStyle w:val="CustomHeading"/></w:pPr><w:r><w:t>Nội dung hội thảo</w:t></w:r></w:p>'
            .'<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Trước ảnh </w:t>'.$this->drawing('small', 'Logo khoa').'<w:t> sau ảnh</w:t></w:r></w:p>'
            .'<w:p><w:r>'.$this->drawing('large', 'Sinh viên tham gia').'</w:r></w:p>'
            .'<w:p><w:pPr><w:pStyle w:val="Caption"/></w:pPr><w:r><w:t>Hình 1: Hoạt động tại trường</w:t></w:r></w:p>'
            .'<w:p><w:hyperlink r:id="link"><w:r><w:t>Trang tham khảo</w:t></w:r></w:hyperlink></w:p>';
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody($body),
            'word/styles.xml' => '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:style w:styleId="TDU_Title"><w:name w:val="Title"/></w:style><w:style w:styleId="CustomHeading"><w:basedOn w:val="Heading2"/></w:style></w:styles>',
            'word/_rels/document.xml.rels' => '<Relationships><Relationship Id="large" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/large.png"/><Relationship Id="small" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/small.png"/><Relationship Id="unused" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/unused.png"/><Relationship Id="link" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink" Target="https://example.org" TargetMode="External"/></Relationships>',
            'word/media/small.png' => base64_decode(self::PNG),
            'word/media/large.png' => $this->png(320, 200),
            'word/media/unused.png' => base64_decode(self::PNG),
        ]));
        $this->assertSame('Hội thảo khoa học', $article['title']);
        $this->assertSame('Hội thảo khoa học', $article['seo_title']);
        $this->assertStringStartsWith('Đoạn giới thiệu đủ dài', $article['excerpt']);
        $this->assertSame($article['excerpt'], $article['seo_description']);
        $this->assertStringContainsString('<h3>Nội dung hội thảo</h3>', $article['content']);
        $this->assertMatchesRegularExpression('~<strong>Trước ảnh </strong><img[^>]+alt="Logo khoa"[^>]*>.*<strong> sau ảnh</strong>~s', $article['content']);
        $this->assertMatchesRegularExpression('~<figure><img[^>]+alt="Sinh viên tham gia"[^>]*>.*<figcaption>Hình 1: Hoạt động tại trường</figcaption></figure>~s', $article['content']);
        $this->assertStringContainsString('href="https://example.org"', $article['content']);
        $this->assertStringNotContainsString('Hội thảo khoa học', $article['content']);
        $this->assertCount(2, Storage::disk('public')->allFiles());
        $this->assertSame($this->png(320, 200), Storage::disk('public')->get($article['thumbnail']));
        $this->assertSame([], $article['warnings']);
    }

    public function test_word_lists_preserve_levels_numbering_and_resume_after_paragraph(): void
    {
        $item = static fn (int $level, string $text): string => '<w:p><w:pPr><w:numPr><w:ilvl w:val="'.$level.'"/><w:numId w:val="7"/></w:numPr></w:pPr><w:r><w:t>'.$text.'</w:t></w:r></w:p>';
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody('<w:p><w:r><w:t>Danh sách</w:t></w:r></w:p>'.$item(0, 'Mục A').$item(1, 'Con A').$item(1, 'Con B').$item(0, 'Mục B').'<w:p><w:r><w:t>Đoạn ngắt</w:t></w:r></w:p>'.$item(0, 'Mục C')),
            'word/numbering.xml' => '<w:numbering xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:abstractNum w:abstractNumId="1"><w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="decimal"/></w:lvl><w:lvl w:ilvl="1"><w:start w:val="1"/><w:numFmt w:val="bullet"/></w:lvl></w:abstractNum><w:num w:numId="7"><w:abstractNumId w:val="1"/><w:lvlOverride w:ilvl="0"><w:startOverride w:val="3"/></w:lvlOverride></w:num></w:numbering>',
        ]));
        $this->assertStringContainsString('<ol start="3"><li><p>Mục A</p><ul><li><p>Con A</p></li><li><p>Con B</p></li></ul></li><li><p>Mục B</p></li></ol>', $article['content']);
        $this->assertStringContainsString('<ol start="5"><li><p>Mục C</p></li></ol>', $article['content']);
    }

    public function test_word_table_preserves_rowspan_colspan_and_real_headers(): void
    {
        $table = '<w:tbl><w:tr><w:trPr><w:tblHeader/></w:trPr><w:tc><w:tcPr><w:gridSpan w:val="2"/></w:tcPr><w:p><w:r><w:t>Tiêu đề bảng</w:t></w:r></w:p></w:tc></w:tr>'
            .'<w:tr><w:tc><w:tcPr><w:vMerge w:val="restart"/></w:tcPr><w:p><w:r><w:t>Gộp hàng</w:t></w:r></w:p></w:tc><w:tc><w:p><w:r><w:t>Ô A</w:t></w:r></w:p></w:tc></w:tr>'
            .'<w:tr><w:tc><w:tcPr><w:vMerge/></w:tcPr><w:p/></w:tc><w:tc><w:p><w:r><w:t>Ô B</w:t></w:r></w:p><w:tbl><w:tr><w:tc><w:p><w:r><w:t>Bảng trong ô</w:t></w:r></w:p></w:tc></w:tr></w:tbl></w:tc></w:tr></w:tbl>';
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody('<w:p><w:r><w:t>Báo cáo</w:t></w:r></w:p>'.$table),
        ]));
        $this->assertStringContainsString('<th colspan="2"><p>Tiêu đề bảng</p></th>', $article['content']);
        $this->assertStringContainsString('<td rowspan="2"><p>Gộp hàng</p></td>', $article['content']);
        $this->assertMatchesRegularExpression('~Ô A.*Ô B.*<table>.*Bảng trong ô~s', $article['content']);
        $this->assertSame([], $article['warnings']);
    }

    public function test_word_without_title_keeps_intro_and_section_heading(): void
    {
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody('<w:p><w:r><w:t>Đây là đoạn văn mở đầu có nội dung hoàn chỉnh.</w:t></w:r></w:p><w:p><w:pPr><w:pStyle w:val="Heading1"/></w:pPr><w:r><w:t>Nội dung tiếp theo</w:t></w:r></w:p>'),
        ]));
        $this->assertSame('sample', $article['title']);
        $this->assertStringContainsString('Đây là đoạn văn mở đầu', $article['content']);
        $this->assertStringContainsString('<h2>Nội dung tiếp theo</h2>', $article['content']);
        $this->assertNotEmpty($article['warnings']);
    }

    public function test_word_plain_title_after_school_letterhead_is_recognized(): void
    {
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody('<w:p><w:r><w:t>TRƯỜNG ĐẠI HỌC THÀNH ĐÔ</w:t></w:r></w:p><w:p><w:r><w:t>KHOA CÔNG NGHỆ THÔNG TIN</w:t></w:r></w:p><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>Hội nghị sinh viên</w:t></w:r></w:p><w:p><w:r><w:t>Đoạn mở đầu giới thiệu chương trình hội nghị và các hoạt động của sinh viên.</w:t></w:r></w:p>'),
        ]));
        $this->assertSame('Hội nghị sinh viên', $article['title']);
        $this->assertStringContainsString('TRƯỜNG ĐẠI HỌC THÀNH ĐÔ', $article['content']);
        $this->assertStringContainsString('Đoạn mở đầu', $article['content']);
    }

    public function test_invalid_archive_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(DocumentArticleImporter::class)->import($this->word(['[Content_Types].xml' => '<Types/>']));
    }

    public function test_oversized_xml_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(DocumentArticleImporter::class)->import($this->word(['word/document.xml' => str_repeat(' ', 2097153)]));
    }

    public function test_import_action_creates_only_valid_drafts(): void
    {
        $this->actingAs($this->createUser('admin'));
        $category = Category::create(['name' => 'Tin', 'slug' => 'tin-tuc-su-kien']);
        Livewire::test(ListPosts::class)
            ->callAction('importLecturerArticles', [
                'category_id' => $category->id,
                'layout_style' => 'standard',
                'document_files' => [
                    $this->upload('broken.docx', 'invalid'),
                    $this->upload('news.md', "# News\n\nTest content"),
                ],
            ])->assertHasNoActionErrors();

        $draft = Post::sole();
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->published_at);
        $this->assertSame('News', $draft->title);
        $this->assertSame('News', $draft->seo_title);
        $this->assertSame('Test content', $draft->seo_description);
        $this->get(route('posts.show', $draft->slug))->assertNotFound();
        $this->assertSame([], FileUploadConfiguration::storage()->allFiles());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_quick_import_populates_the_form_without_publishing(): void
    {
        $this->actingAs($this->createUser('admin'));
        Livewire::test(CreatePost::class)
            ->set('data.status', 'published')
            ->set('data.quick_import_file', [$this->upload('article.md', "# Quick\n\nTest content")])
            ->assertSet('data.status', 'draft')
            ->assertSet('data.title', 'Quick')
            ->assertSet('data.slug', 'quick')
            ->assertSet('data.seo_title', 'Quick')
            ->assertSet('data.seo_description', 'Test content');

        $this->assertDatabaseCount('posts', 0);
        $this->assertSame([], FileUploadConfiguration::storage()->allFiles());
    }

    public function test_failed_quick_import_keeps_the_form_and_removes_the_upload(): void
    {
        $this->actingAs($this->createUser('admin'));
        Livewire::test(CreatePost::class)
            ->set('data.title', 'Giữ tiêu đề')
            ->set('data.quick_import_file', [$this->upload('broken.docx', 'invalid')])
            ->assertSet('data.title', 'Giữ tiêu đề')
            ->assertSet('data.quick_import_file', []);

        $this->assertDatabaseCount('posts', 0);
        $this->assertSame([], FileUploadConfiguration::storage()->allFiles());
    }

    public function test_same_title_imports_have_unique_slugs_and_edit_keeps_existing_url(): void
    {
        $author = $this->createUser('admin');
        $this->actingAs($author);
        $category = Category::create(['name' => 'Tin', 'slug' => 'tin-tuc-su-kien']);
        $service = app(ImportDraft::class);
        $first = $service->create($this->upload('first.md', "# Hội thảo\n\nBài số một"), $author->id, $category->id, 'standard', false);
        $second = $service->create($this->upload('second.md', "# Hội thảo\n\nBài số hai"), $author->id, $category->id, 'standard', false);
        $this->assertSame('hoi-thao', $first->slug);
        $this->assertSame('hoi-thao-1', $second->slug);

        Livewire::test(EditPost::class, ['record' => $first->getRouteKey()])
            ->set('data.quick_import_file', [$this->upload('updated.md', "# Tiêu đề mới\n\nNội dung mới")])
            ->set('data.title', 'Hội thảo cập nhật')
            ->assertSet('data.slug', 'hoi-thao')
            ->assertSet('data.seo_title', 'Tiêu đề mới')
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('hoi-thao', $first->fresh()->slug);
        $this->assertSame('draft', $first->fresh()->status);
    }

    public function test_word_with_single_plain_paragraph_uses_filename_without_losing_text(): void
    {
        $article = app(DocumentArticleImporter::class)->import($this->word([
            'word/document.xml' => $this->wordBody('<w:p><w:r><w:t>Nội dung ngắn</w:t></w:r></w:p>'),
        ]));
        $this->assertSame('sample', $article['title']);
        $this->assertStringContainsString('<p>Nội dung ngắn</p>', $article['content']);
    }

    public function test_admin_can_publish_an_undated_draft_after_review(): void
    {
        $author = $this->createUser('admin');
        $this->actingAs($author);
        $category = Category::create(['name' => 'Tin', 'slug' => 'tin-tuc-su-kien']);
        $post = Post::create([
            'title' => 'News', 'slug' => 'news', 'content' => '<p>Test</p>',
            'user_id' => $author->id, 'category_id' => $category->id, 'status' => 'draft',
        ]);
        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->set('data.status', 'published')
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Post::published()->whereKey($post)->exists());
    }
}
