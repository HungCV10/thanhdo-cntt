<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Category;
use App\Models\Post;
use App\Services\DocumentArticleImporter;
use App\Services\Documents\ArticleSanitizer;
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
            ->assertSet('data.title', 'Quick');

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
