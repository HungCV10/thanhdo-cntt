<?php

namespace Tests\Feature;

use App\Filament\Resources\AdminAuditEntries\AdminAuditEntryResource;
use App\Filament\Resources\AdminAuditEntries\Pages\ListAdminAuditEntries;
use App\Filament\Resources\Posts\Pages\HistoryPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\PostResource;
use App\Models\AdminAuditEntry;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AdminAccounts;
use App\Services\Documents\DuplicateImport;
use App\Services\Documents\ImportDraft;
use App\Services\PostLifecycle;
use Filament\Actions\Testing\TestAction;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Livewire\Livewire;
use Tests\TestCase;

class PostHistoryTest extends TestCase
{
    private function category(string $slug = 'tin-tuc-su-kien'): Category
    {
        return Category::create(['name' => $slug, 'slug' => $slug]);
    }

    private function article(User $author, Category $category, string $slug = 'history', array $attributes = []): Post
    {
        return Post::create([
            'title' => 'Phiên bản đầu', 'slug' => $slug, 'content' => '<p>Nội dung đầu tiên</p>',
            'category_id' => $category->id, 'user_id' => $author->id, 'status' => 'draft', ...$attributes,
        ]);
    }

    public function test_revision_captures_editor_and_public_views_do_not_create_versions(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $post = $this->article($admin, $this->category());
        $first = $post->revisions()->sole();
        $this->assertSame('created', $first->event);
        $this->assertSame($admin->id, $first->actor_id);
        $this->assertSame('Nội dung đầu tiên', strip_tags($first->snapshot['content']));
        $post->update(['title' => 'Đã chỉnh sửa', 'status' => 'published', 'published_at' => now()]);
        $this->assertSame('published', $post->revisions()->latest('id')->first()->event);
        $this->assertSame(2, $post->revisions()->count());
        $this->get(route('posts.show', $post->slug))->assertOk();
        $this->assertSame(1, $post->fresh()->view_count);
        $this->assertSame(2, $post->revisions()->count());
        $post->update(['title' => 'Đã chỉnh sửa']);
        $this->assertSame(2, $post->revisions()->count());
        $this->assertDatabaseHas('admin_audit_entries', ['subject_type' => 'post', 'subject_id' => $post->id, 'action' => 'post.published']);
    }

    public function test_existing_article_gets_original_snapshot_before_first_change(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $post = Post::withoutEvents(fn () => $this->article($admin, $this->category()));
        $this->assertSame(0, $post->revisions()->count());
        $post->update(['content' => '<p>Bản mới</p>']);
        $versions = $post->revisions()->orderBy('id')->get();
        $this->assertSame(['baseline', 'updated'], $versions->pluck('event')->all());
        $this->assertSame('<p>Nội dung đầu tiên</p>', $versions[0]->snapshot['content']);
        $this->assertNull($versions[0]->actor_id);
        $this->assertSame('<p>Bản mới</p>', $versions[1]->snapshot['content']);
    }

    public function test_history_page_restores_selected_version_as_draft_and_keeps_last_content(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $post = $this->article($admin, $this->category(), attributes: ['view_count' => 18]);
        $first = $post->revisions()->sole();
        $post->update(['title' => 'Bản sau', 'slug' => 'current-url', 'content' => '<p>Nội dung sau</p>', 'status' => 'published', 'published_at' => now()]);
        $other = $post->revisions()->latest('id')->first();
        $this->get(PostResource::getUrl('history', ['record' => $post]))->assertOk()->assertSee('Lịch sử chỉnh sửa');
        Livewire::test(HistoryPost::class, ['record' => $post->slug])
            ->assertSee('So sánh nội dung')
            ->call('selectRevision', $first->id)
            ->assertSet('selectedRevisionId', $first->id)
            ->assertSee('sandbox=""', escape: false)
            ->callAction('restoreVersion')
            ->assertHasNoActionErrors()
            ->assertRedirect(PostResource::getUrl('review', ['record' => $post]));
        $post->refresh();
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->assertSame('current-url', $post->slug);
        $this->assertSame(18, $post->view_count);
        $this->assertSame('Phiên bản đầu', $post->title);
        $this->assertSame('<p>Nội dung đầu tiên</p>', $post->content);
        $this->assertSame('<p>Nội dung sau</p>', $other->fresh()->snapshot['content']);
        $this->assertSame('version_restored', $post->revisions()->latest('id')->first()->event);
        $this->assertSame($first->id, $post->revisions()->latest('id')->first()->restored_from_id);
        $this->get(route('posts.show', $post->slug))->assertNotFound();
    }

    public function test_revision_from_another_article_is_not_accessible(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $category = $this->category();
        $first = $this->article($admin, $category);
        $second = $this->article($admin, $category, 'other');
        Livewire::test(HistoryPost::class, ['record' => $first->slug])
            ->call('selectRevision', $second->revisions()->sole()->id)->assertNotFound();
        $this->assertSame('Phiên bản đầu', $first->fresh()->title);
    }

    public function test_history_and_audit_require_an_active_admin(): void
    {
        $admin = $this->createUser('admin');
        $post = $this->article($admin, $this->category());
        $urls = [PostResource::getUrl('history', ['record' => $post]), AdminAuditEntryResource::getUrl('index')];
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $other = User::create(['name' => 'Other', 'email' => 'other@example.invalid', 'password' => 'TestFixture123456', 'role' => 'user']);
        foreach ($urls as $url) {
            $this->actingAs($other)->get($url)->assertForbidden();
        }
        $other->update(['role' => 'admin', 'is_active' => false]);
        foreach ($urls as $url) {
            $this->actingAs($other)->get($url)->assertForbidden();
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_trash_restore_and_force_delete_preserve_audit(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $post = $this->article($admin, $this->category(), attributes: ['status' => 'published', 'published_at' => now()]);
        app(PostLifecycle::class)->archive($admin, $post);
        Livewire::test(ListPosts::class)->callAction(TestAction::make('delete')->table($post));
        $this->assertSoftDeleted($post);
        $this->assertSame('trashed', $post->revisions()->latest('id')->first()->event);
        $this->get(route('posts.show', $post->slug))->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee(route('posts.show', $post->slug));
        $this->get(PostResource::getUrl('review', ['record' => $post]))->assertNotFound();

        $trashed = Post::onlyTrashed()->findOrFail($post->id);
        Livewire::test(ListPosts::class)->set('activeTab', 'all')->assertCanNotSeeTableRecords([$trashed])
            ->set('activeTab', 'trash')->assertCanSeeTableRecords([$trashed])
            ->callAction(TestAction::make('restore')->table($trashed));
        $restored = Post::findOrFail($post->id);
        $this->assertSame('draft', $restored->status);
        $this->assertNull($restored->published_at);
        $this->assertSame('history', $restored->slug);
        $this->assertSame('restored', $restored->revisions()->latest('id')->first()->event);

        app(PostLifecycle::class)->archive($admin, $restored);
        $restored->delete();
        $trashed = Post::onlyTrashed()->findOrFail($post->id);
        Livewire::test(ListPosts::class)->set('activeTab', 'trash')->callAction(TestAction::make('forceDelete')->table($trashed));
        $this->assertModelMissing($post);
        $this->assertDatabaseMissing('post_revisions', ['post_id' => $post->id]);
        $this->assertDatabaseHas('admin_audit_entries', ['action' => 'post.purged', 'subject_id' => $post->id]);
    }

    public function test_trashed_import_reserves_fingerprints_slug_and_references(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $category = $this->category('custom');
        $source = "# File mẫu\n\nNội dung bài viết để thử.";
        $service = app(ImportDraft::class);
        $post = $service->create(UploadedFile::fake()->createWithContent('a.md', $source), $admin->id, $category->id, 'standard', false);
        $this->assertSame('imported', $post->revisions()->sole()->event);
        app(PostLifecycle::class)->archive($admin, $post);
        $post->delete();
        $this->assertFalse($category->canBeDeleted());
        $this->assertSame('file-mau-1', ImportDraft::uniqueSlug('File mẫu'));
        try {
            $service->create(UploadedFile::fake()->createWithContent('b.md', $source), $admin->id, $category->id, 'standard', false);
            $this->fail('Expected duplicate');
        } catch (DuplicateImport $error) {
            $this->assertTrue($error->post->trashed());
            $this->assertSame($post->id, $error->post->id);
        }
        $this->assertSame(1, Post::withTrashed()->count());
    }

    public function test_trash_prevents_deleting_the_article_author(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $author = User::create(['name' => 'Author', 'email' => 'author2@example.invalid', 'password' => 'FixturePassword1234', 'role' => 'user']);
        $post = $this->article($author, $this->category(), attributes: ['status' => 'archived']);
        $post->delete();
        $this->assertFalse(app(AdminAccounts::class)->delete($admin, $author));
        $this->assertModelExists($author);
    }

    public function test_admin_audit_does_not_store_credentials_or_configuration_values(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $target = User::create(['name' => 'Test', 'email' => 'target@example.invalid', 'password' => 'FixturePassword1234', 'role' => 'user']);
        $password = 'NewFixturePassword583';
        app(AdminAccounts::class)->update($admin, $target, ['password' => $password, 'email' => 'changed@example.invalid']);
        SiteSetting::set('test_config', 'fixture-confidential-value');
        event(new Login('web', $admin, false));
        event(new Logout('web', $admin));
        $record = AdminAuditEntry::where('action', 'user.password_changed')->sole();
        $this->assertEqualsCanonicalizing(['email', 'password'], $record->details['fields']);
        $log = AdminAuditEntry::all()->toJson();
        foreach ([$password, $target->fresh()->password, 'changed@example.invalid', 'fixture-confidential-value'] as $value) {
            $this->assertStringNotContainsString($value, $log);
        }
        $this->assertDatabaseHas('admin_audit_entries', ['action' => 'user.login', 'actor_id' => $admin->id]);
        $this->assertDatabaseHas('admin_audit_entries', ['action' => 'user.logout', 'actor_id' => $admin->id]);
        $this->assertFalse(Gate::allows('update', $record));
        $this->assertFalse(Gate::allows('delete', $record));
        Livewire::test(ListAdminAuditEntries::class)->filterTable('action', 'user.password_changed')->assertCanSeeTableRecords([$record]);
        app(AdminAccounts::class)->update($admin, $target, ['is_active' => false]);
        app(AdminAccounts::class)->update($admin, $target, ['is_active' => true]);
        $this->assertDatabaseHas('admin_audit_entries', ['action' => 'user.locked', 'subject_id' => $target->id]);
        $this->assertDatabaseHas('admin_audit_entries', ['action' => 'user.unlocked', 'subject_id' => $target->id]);
    }

    public function test_revision_write_failure_rolls_back_article_change(): void
    {
        $this->actingAs($admin = $this->createUser('admin'));
        $post = $this->article($admin, $this->category());
        $before = AdminAuditEntry::count();
        PostRevision::creating(function () {
            throw new InvalidArgumentException('Test revision failure');
        });
        try {
            $post->update(['title' => 'Không được lưu']);
            $this->fail('Expected failed revision');
        } catch (InvalidArgumentException) {
            $this->assertSame('Phiên bản đầu', $post->fresh()->title);
        }
        $this->assertSame(1, $post->revisions()->count());
        $this->assertSame($before, AdminAuditEntry::count());
    }

    public function test_rollback_keeps_archived_article_data(): void
    {
        $admin = $this->createUser('admin');
        $post = $this->article($admin, $this->category(), attributes: ['status' => 'archived']);
        $post->delete();
        $migration = require database_path('migrations/2026_12_23_000001_add_post_history_and_admin_audit.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('posts', 'deleted_at'));
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'archived', 'title' => 'Phiên bản đầu']);
        $migration->up();
        $this->assertTrue(Schema::hasTable('post_revisions'));
        $this->assertTrue(Schema::hasTable('admin_audit_entries'));
        $this->assertFalse(Post::published()->whereKey($post)->exists());
    }
}
