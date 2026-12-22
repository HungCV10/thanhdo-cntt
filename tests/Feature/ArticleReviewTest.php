<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Pages\ReviewPost;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\Documents\DuplicateImport;
use App\Services\Documents\ImportDraft;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ArticleReviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function category(string $slug = 'tin-tuc-su-kien'): Category
    {
        return Category::create(['name' => $slug, 'slug' => $slug]);
    }

    private function draft(User $author, Category $category, array $overrides = []): Post
    {
        return Post::create([
            'title' => 'Tin hội thảo', 'slug' => 'tin-hoi-thao', 'content' => '<p>Nội dung kiểm tra</p>',
            'user_id' => $author->id, 'category_id' => $category->id, 'status' => 'draft',
            ...$overrides,
        ]);
    }

    public function test_review_is_admin_only_and_does_not_increment_views_or_publish(): void
    {
        $admin = $this->createUser('admin');
        $post = $this->draft($admin, $this->category());
        $url = PostResource::getUrl('review', ['record' => $post]);
        $this->get($url)->assertRedirect('/admin/login');
        $user = User::create(['name' => 'User', 'email' => 'user@example.invalid', 'password' => bin2hex(random_bytes(16)), 'role' => 'user', 'is_active' => true]);
        $this->actingAs($user)->get($url)->assertForbidden();
        $user->update(['role' => 'admin', 'is_active' => false]);
        $this->actingAs($user)->get($url)->assertForbidden();
        $this->actingAs($admin)->get($url)->assertOk()->assertSee('Desktop')->assertSee('Mobile')->assertSee('Nội dung kiểm tra');
        $this->get(route('posts.show', $post->slug))->assertNotFound();
        $this->assertSame(0, $post->fresh()->view_count);
        $this->assertSame('draft', $post->fresh()->status);
    }

    public function test_review_uses_isolated_filtered_html_and_saves_final_category_on_confirmation(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $category = $this->category();
        $target = $this->category('nghien-cuu-khoa-hoc');
        $post = $this->draft($author, $category, [
            'content' => '<div class="tdu-imported-article tdu-layout-standard" data-imported-layout="standard"><p onclick="alert(1)">An toàn</p><script>alert(1)</script></div>',
        ]);

        $component = Livewire::test(ReviewPost::class, ['record' => $post->slug])
            ->assertSee('sandbox=""', escape: false)
            ->assertSee('srcdoc=', escape: false)
            ->assertDontSee('onclick=&quot;alert(1)&quot;', escape: false)
            ->assertDontSee('&lt;script&gt;alert(1)', escape: false)
            ->set('data.category_id', $target->id)
            ->set('data.title', 'Tiêu đề đã kiểm tra')
            ->set('data.seo_title', 'SEO đã kiểm tra');

        $this->assertSame($category->id, $post->fresh()->category_id);
        $component->callAction('publishReviewed')->assertHasNoActionErrors();
        $post->refresh();
        $this->assertSame($target->id, $post->category_id);
        $this->assertSame('Tiêu đề đã kiểm tra', $post->title);
        $this->assertSame('SEO đã kiểm tra', $post->seo_title);
        $this->assertSame('tin-hoi-thao', $post->slug);
        $this->assertSame('published', $post->status);
        $this->assertStringNotContainsString('alert(1)', $post->content);
        $this->assertStringContainsString('data-imported-layout="standard"', $post->content);
        $this->get(route('posts.show', $post->slug))->assertOk()->assertSee('Tiêu đề đã kiểm tra');
    }

    public function test_review_saves_draft_and_schedules_publication(): void
    {
        $this->freezeTime();
        $this->actingAs($author = $this->createUser('admin'));
        $post = $this->draft($author, $this->category());
        $component = Livewire::test(ReviewPost::class, ['record' => $post->slug])
            ->set('data.title', 'Đã sửa')
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('draft', $post->fresh()->status);

        $component->callAction('publishReviewed', ['published_at' => now()->addDay()->format('Y-m-d H:i:s')])
            ->assertHasNoActionErrors();
        $this->assertSame('published', $post->fresh()->status);
        $this->assertTrue($post->fresh()->published_at->isFuture());
        $this->get(route('posts.show', $post->slug))->assertNotFound();
        $this->travel(1)->day();
        $this->get(route('posts.show', $post->slug))->assertOk();
    }

    public function test_review_can_select_embedded_thumbnail_and_reject_unknown_path(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $first = 'posts/imported/202612/first.png';
        $second = 'posts/imported/202612/second.png';
        $post = $this->draft($author, $this->category(), [
            'thumbnail' => $first,
            'content' => '<p><img src="'.asset('storage/'.$first).'" alt="Ảnh 1"><img src="'.asset('storage/'.$second).'" alt="Ảnh 2"></p>',
        ]);
        $review = Livewire::test(ReviewPost::class, ['record' => $post->slug])
            ->set('data.thumbnail', $second)->call('save')->assertHasNoFormErrors();
        $this->assertSame($second, $post->fresh()->thumbnail);
        $review->set('data.thumbnail', 'unknown.png')->call('save')->assertHasFormErrors(['thumbnail']);
        $this->assertSame($second, $post->fresh()->thumbnail);
    }

    public function test_import_batch_redirects_to_review_and_reports_each_file(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $category = $this->category();
        Livewire::test(ListPosts::class)->callAction('importLecturerArticles', [
            'category_id' => $category->id, 'layout_style' => 'standard',
            'document_files' => [
                UploadedFile::fake()->createWithContent('broken.docx', 'Bad file'),
                UploadedFile::fake()->createWithContent('first.md', "# Tin khoa\n\nĐoạn giới thiệu"),
                UploadedFile::fake()->createWithContent('renamed.md', "# Tin khoa\n\nĐoạn giới thiệu"),
                UploadedFile::fake()->createWithContent('another.md', "# Tin mới\n\nĐoạn thứ hai"),
            ],
        ])->assertHasNoActionErrors()->assertRedirect(PostResource::getUrl('review', ['record' => 'tin-khoa']));
        $posts = Post::orderBy('id')->get();
        $this->assertCount(2, $posts);
        $this->assertSame(['error', 'created', 'duplicate', 'created'], array_column(session('post_import_review.entries'), 'status'));
        $this->assertSame([$posts[0]->id, $posts[0]->id], array_slice(array_column(session('post_import_review.entries'), 'post_id'), 1, 2));
        Livewire::test(ReviewPost::class, ['record' => $posts[0]->slug])
            ->assertSee('broken.docx')->assertSee('renamed.md')->assertSee('Trùng tài liệu')->assertSee('another.md');
        $this->assertDatabaseCount('posts', 2);
        $this->assertSame(0, Post::published()->count());
    }

    public function test_resaved_documents_with_same_normalized_content_are_not_duplicated(): void
    {
        $author = $this->createUser('admin');
        $category = $this->category();
        $service = app(ImportDraft::class);
        $first = $service->create(UploadedFile::fake()->createWithContent('a.md', "# Tin khoa\n\nNội dung"), $author->id, $category->id, 'standard', false);
        try {
            $service->create(UploadedFile::fake()->createWithContent('b.md', "# Tin khoa\n\nNội dung\n\n"), $author->id, $category->id, 'academic_box', false);
            $this->fail('Expected duplicate');
        } catch (DuplicateImport $error) {
            $this->assertTrue($error->post->is($first));
        }
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_duplicate_embedded_images_are_cleaned_and_first_draft_is_kept(): void
    {
        $author = $this->createUser('admin');
        $category = $this->category();
        $service = app(ImportDraft::class);
        $html = '<h1>Hội thảo</h1><p>Bài viết</p><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=">';
        $first = $service->create(UploadedFile::fake()->createWithContent('first.html', $html), $author->id, $category->id, 'standard', false);
        $images = Storage::disk('public')->allFiles();
        $this->assertCount(1, $images);
        try {
            $service->create(UploadedFile::fake()->createWithContent('second.html', $html."\n"), $author->id, $category->id, 'freeform_full', false);
            $this->fail('Expected duplicate');
        } catch (DuplicateImport $error) {
            $this->assertTrue($error->post->is($first));
        }
        $this->assertSame($images, Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_review_rejects_publication_if_the_content_changed_after_opening(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $post = $this->draft($author, $this->category());
        $review = Livewire::test(ReviewPost::class, ['record' => $post->slug]);
        $post->update(['content' => '<p>Đã chỉnh sửa ở nơi khác</p>']);
        $review->callAction('publishReviewed')->assertHasErrors(['data.title']);
        $this->assertSame('draft', $post->fresh()->status);
    }

    public function test_fingerprint_migration_can_roll_back_and_reapply_without_losing_posts(): void
    {
        $post = $this->draft($this->createUser('admin'), $this->category());
        $migration = require database_path('migrations/2026_12_22_000001_add_import_fingerprints_to_posts.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('posts', 'import_source_hash'));
        $this->assertSame('Tin hội thảo', $post->fresh()->title);
        $migration->up();
        $this->assertTrue(Schema::hasColumn('posts', 'import_source_hash'));
        $this->assertNull($post->fresh()->import_source_hash);
    }
}
