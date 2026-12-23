<?php

namespace Tests\Feature;

use App\Enums\PostPublicationState;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Pages\ReviewPost;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Widgets\PendingPostsWidget;
use App\Filament\Widgets\StatsOverview;
use App\Models\Category;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    private function category(string $slug = 'tin-tuc-su-kien'): Category
    {
        return Category::create(['name' => $slug, 'slug' => $slug]);
    }

    private function createPostFixture(User $author, Category $category, string $slug, array $overrides = []): Post
    {
        return Post::create([
            'title' => $slug, 'slug' => $slug, 'content' => '<p>Nội dung thử nghiệm</p>',
            'user_id' => $author->id, 'category_id' => $category->id, 'status' => 'draft',
            ...$overrides,
        ]);
    }

    public function test_publication_tabs_and_pending_widget_match_public_scope(): void
    {
        $this->freezeTime();
        $this->actingAs($author = $this->createUser('admin'));
        $category = $this->category();
        $draft = $this->createPostFixture($author, $category, 'draft');
        $published = $this->createPostFixture($author, $category, 'published', ['status' => 'published', 'published_at' => now()]);
        $scheduled = $this->createPostFixture($author, $category, 'scheduled', ['status' => 'published', 'published_at' => now()->addDay()]);
        $archived = $this->createPostFixture($author, $category, 'archived', ['status' => 'archived', 'published_at' => now()->subDay()]);
        $undated = $this->createPostFixture($author, $category, 'undated', ['status' => 'published']);
        $unknown = $this->createPostFixture($author, $category, 'unknown', ['status' => 'unknown']);
        $cases = [
            'draft' => [$draft],
            'published' => [$published],
            'scheduled' => [$scheduled],
            'archived' => [$archived],
            'needs_review' => [$undated, $unknown],
        ];
        $all = collect([$draft, $published, $scheduled, $archived, $undated, $unknown]);
        foreach ($cases as $state => $expected) {
            $this->assertCount(count($expected), Post::inPublicationState(PostPublicationState::from($state))->get());
            Livewire::test(ListPosts::class)->set('activeTab', $state)
                ->assertCanSeeTableRecords($expected)
                ->assertCanNotSeeTableRecords($all->reject(fn (Post $record) => in_array($record->id, array_column($expected, 'id'))));
        }
        $this->assertSame([$published->id], Post::published()->pluck('id')->all());
        Livewire::withoutLazyLoading()->test(PendingPostsWidget::class)
            ->assertCanSeeTableRecords([$draft, $undated, $unknown])
            ->assertCanNotSeeTableRecords([$published, $scheduled, $archived]);
        $this->get('/sitemap.xml')->assertSee(route('posts.show', $published->slug))->assertDontSee(route('posts.show', $scheduled->slug));
    }

    public function test_dashboard_counts_scheduled_and_actual_upcoming_events_correctly(): void
    {
        $this->freezeTime();
        $this->actingAs($author = $this->createUser('admin'));
        $category = $this->category();
        $this->createPostFixture($author, $category, 'live', ['status' => 'published', 'published_at' => now()]);
        $this->createPostFixture($author, $category, 'future', ['status' => 'published', 'published_at' => now()->addDay()]);
        $this->createPostFixture($author, $category, 'undated', ['status' => 'published']);
        $this->createPostFixture($author, $category, 'draft');
        $this->createPostFixture($author, $category, 'draft-2');
        foreach (['past' => now()->subDay(), 'future' => now()->addDay()] as $slug => $starts) {
            Event::create(['title' => $slug, 'slug' => $slug, 'start_datetime' => $starts, 'status' => 'upcoming']);
        }
        $this->get('/admin')->assertOk();
        $component = Livewire::withoutLazyLoading()->test(StatsOverview::class);
        $stats = (new \ReflectionMethod(StatsOverview::class, 'getStats'))->invoke($component->instance());
        $this->assertSame([2, 1, 1, 1, 0, 1], array_map(fn ($stat) => $stat->getValue(), $stats));
    }

    public function test_filters_find_author_category_featured_and_publication_dates(): void
    {
        $this->freezeTime();
        $this->actingAs($author = $this->createUser('admin'));
        $other = User::create(['name' => 'Second', 'email' => 'second@example.invalid', 'password' => bin2hex(random_bytes(18)), 'role' => 'user']);
        $category = $this->category();
        $secondCategory = $this->category('nghien-cuu-khoa-hoc');
        $matched = $this->createPostFixture($author, $category, 'matched', ['status' => 'published', 'published_at' => now(), 'is_featured' => true]);
        $wrongAuthor = $this->createPostFixture($other, $category, 'other-author', ['status' => 'published', 'published_at' => now(), 'is_featured' => true]);
        $wrongCategory = $this->createPostFixture($author, $secondCategory, 'other-category', ['status' => 'published', 'published_at' => now(), 'is_featured' => true]);
        $wrongDate = $this->createPostFixture($author, $category, 'old', ['status' => 'published', 'published_at' => now()->subDays(7), 'is_featured' => true]);
        $notFeatured = $this->createPostFixture($author, $category, 'not-featured', ['status' => 'published', 'published_at' => now()]);
        Livewire::test(ListPosts::class)
            ->filterTable('user_id', $author->id)->filterTable('category_id', $category->id)
            ->filterTable('is_featured', true)->filterTable('publication_date', ['from' => now()->toDateString(), 'until' => now()->toDateString()])
            ->assertCanSeeTableRecords([$matched])
            ->assertCanNotSeeTableRecords([$wrongAuthor, $wrongCategory, $wrongDate, $notFeatured]);
    }

    public function test_archive_hides_public_post_restore_keeps_slug_and_permanent_delete_requires_archive(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $post = $this->createPostFixture($author, $this->category(), 'public-post', ['status' => 'published', 'published_at' => now()]);
        $url = route('posts.show', $post->slug);
        $this->get($url)->assertOk();
        $this->assertFalse(Gate::allows('delete', $post));
        $table = Livewire::test(ListPosts::class);
        $table->assertActionHidden(TestAction::make('delete')->table($post))
            ->callAction(TestAction::make('archive')->table($post));
        $post->refresh();
        $this->assertSame('archived', $post->status);
        $this->assertTrue(Gate::allows('delete', $post));
        $this->assertSame('<p>Nội dung thử nghiệm</p>', $post->content);
        $this->get($url)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($url);

        Livewire::test(ReviewPost::class, ['record' => $post->slug])
            ->assertActionHidden('publishReviewed')->callAction('returnToDraft');
        $this->assertSame('draft', $post->fresh()->status);
        $this->assertNull($post->fresh()->published_at);
        $this->assertSame('public-post', $post->fresh()->slug);
        $this->assertFalse(Gate::allows('delete', $post->fresh()));
    }

    public function test_bulk_archive_and_per_record_delete_authorization(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $category = $this->category();
        $first = $this->createPostFixture($author, $category, 'first', ['status' => 'published', 'published_at' => now()]);
        $second = $this->createPostFixture($author, $category, 'second');
        $third = $this->createPostFixture($author, $category, 'third');
        Livewire::test(ListPosts::class)->selectTableRecords([$first, $second])
            ->callAction(TestAction::make('archiveSelected')->table()->bulk());
        $this->assertSame('archived', $first->fresh()->status);
        $this->assertSame('archived', $second->fresh()->status);
        $this->assertSame('draft', $third->fresh()->status);
        Livewire::test(ListPosts::class)->selectTableRecords([$first, $third])
            ->callAction(TestAction::make('delete')->table()->bulk());
        $this->assertModelMissing($first);
        $this->assertModelExists($third);
        $this->assertModelExists($second);
    }

    public function test_system_category_slug_is_immutable_and_bulk_deletion_preserves_protected_records(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $system = $this->category();
        $linked = $this->category('linked-category');
        $unused = $this->category('unused-category');
        $this->createPostFixture($author, $linked, 'linked-post');
        Livewire::test(EditCategory::class, ['record' => $system->id])
            ->set('data.name', 'Tên hiển thị mới')->call('save')->assertHasNoFormErrors();
        $this->assertSame('tin-tuc-su-kien', $system->fresh()->slug);
        $this->assertSame('Tên hiển thị mới', $system->fresh()->name);
        try {
            $system->fresh()->update(['slug' => 'changed']);
            $this->fail('Expected protected system slug');
        } catch (ValidationException) {
            $this->assertSame('tin-tuc-su-kien', $system->fresh()->slug);
        }
        $this->assertFalse(Gate::allows('delete', $system));
        $this->assertFalse(Gate::allows('delete', $linked));
        $this->assertTrue(Gate::allows('delete', $unused));
        Livewire::test(ListCategories::class)->selectTableRecords([$system, $linked, $unused])
            ->callAction(TestAction::make('delete')->table()->bulk());
        $this->assertModelExists($system);
        $this->assertModelExists($linked);
        $this->assertModelMissing($unused);
    }

    public function test_account_lock_action_uses_existing_session_protection(): void
    {
        $this->actingAs($actor = $this->createUser('admin'));
        $target = User::create(['name' => 'Other admin', 'email' => 'target@example.invalid', 'password' => bin2hex(random_bytes(18)), 'role' => 'admin', 'is_active' => true]);
        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('toggleActive')->table($actor))
            ->callAction(TestAction::make('toggleActive')->table($target));
        $this->assertFalse($target->fresh()->is_active);
        $this->assertTrue($actor->fresh()->is_active);
        Livewire::test(ListUsers::class)->callAction(TestAction::make('toggleActive')->table($target->fresh()));
        $this->assertTrue($target->fresh()->is_active);
    }

    public function test_direct_publication_uses_safe_html_and_archived_article_stays_hidden(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $post = $this->createPostFixture($author, $this->category(), 'manual');
        Livewire::test(EditPost::class, ['record' => $post->slug])
            ->set('data.content', '<p onclick="alert(1)">Bài viết</p><script>alert(1)</script>')
            ->set('data.status', 'published')->call('save')->assertHasNoFormErrors();
        $this->assertStringNotContainsString('alert(1)', $post->fresh()->content);
        $this->assertTrue(Post::published()->whereKey($post)->exists());
        $post->update(['status' => 'archived']);
        Livewire::test(EditPost::class, ['record' => $post->slug])
            ->set('data.title', 'Đã sửa tên')->call('save')->assertHasNoFormErrors();
        $this->assertSame('archived', $post->fresh()->status);
        $this->get(route('posts.show', $post->slug))->assertNotFound();
    }

    public function test_saving_rich_editor_content_keeps_imported_layout(): void
    {
        $this->actingAs($author = $this->createUser('admin'));
        $post = $this->createPostFixture($author, $this->category(), 'layout', [
            'content' => '<div class="tdu-imported-article tdu-layout-academic" data-imported-layout="academic_box"><p>Bản gốc</p></div>',
        ]);
        Livewire::test(EditPost::class, ['record' => $post->slug])
            ->set('data.content', '<p>Đã sửa</p>')
            ->call('save')->assertHasNoFormErrors();
        $this->assertStringContainsString('data-imported-layout="academic_box"', $post->fresh()->content);
        $this->assertStringContainsString('<p>Đã sửa</p>', $post->fresh()->content);
    }
}
