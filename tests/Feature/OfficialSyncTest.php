<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Services\ThanhDoOfficialDataSync;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfficialSyncTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Http::preventStrayRequests();
        Http::fake(['https://thanhdo.edu.vn/*' => Http::response(str_repeat('x', 2000))]);
    }

    public function test_preview_never_downloads_or_writes(): void
    {
        $this->artisan('tdu:sync-official --dry-run')->assertSuccessful();
        Http::assertNothingSent();
        foreach (['users', 'posts', 'categories', 'site_settings', 'events', 'consultation_requests', 'partners', 'student_projects', 'research_projects'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_missing_admin_prevents_sync_without_creating_credentials(): void
    {
        $this->artisan('tdu:sync-official')->assertFailed();
        $this->assertDatabaseCount('users', 0);
        Http::assertNothingSent();
    }

    public function test_sync_keeps_the_original_record_in_trash(): void
    {
        $this->createUser('admin');
        ThanhDoOfficialDataSync::syncAll();
        $post = Post::firstOrFail();
        $post->update(['status' => 'archived', 'title' => 'Giữ bài trong thùng rác']);
        $post->delete();
        $count = Post::withTrashed()->count();
        $this->assertSame(0, ThanhDoOfficialDataSync::syncAll(dryRun: true)['created']);
        $this->assertSame(0, ThanhDoOfficialDataSync::syncAll()['created']);
        $this->assertSame($count, Post::withTrashed()->count());
        $this->assertSoftDeleted($post);
        $this->assertSame('Giữ bài trong thùng rác', Post::withTrashed()->findOrFail($post->id)->title);
    }

    public function test_sync_is_additive_and_does_not_reassign_content(): void
    {
        $requests = [];
        Http::globalMiddleware(static function ($next) use (&$requests) {
            return static function ($request, $options) use ($next, &$requests) {
                $requests[] = [
                    $request->getUri()->getScheme(),
                    $request->getUri()->getHost(),
                    $options['verify'],
                    $options['allow_redirects'],
                ];

                return $next($request, $options);
            };
        });
        $this->createUser('admin');
        $custom = Category::create(['name' => 'Custom', 'slug' => 'thong-bao']);
        SiteSetting::set('hero_banner', 'custom.jpg');
        $result = ThanhDoOfficialDataSync::syncAll();
        $this->assertGreaterThan(0, $result['created']);
        $post = Post::firstOrFail();
        $post->update(['title' => 'Edited', 'category_id' => $custom->id, 'status' => 'draft']);
        $result = ThanhDoOfficialDataSync::syncAll();
        $this->assertSame(0, $result['created']);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Edited', 'category_id' => $custom->id, 'status' => 'draft']);
        $this->assertDatabaseHas('categories', ['slug' => 'thong-bao']);
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_banner', 'value' => 'custom.jpg']);
        $this->assertDatabaseCount('consultation_requests', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
        Http::assertSentCount(8);
        $this->assertSame(array_fill(0, 8, ['https', 'thanhdo.edu.vn', true, false]), $requests);
    }

    public function test_failed_sync_rolls_back_content_and_version(): void
    {
        $this->createUser('admin');
        Event::creating(static function () {
            throw new \RuntimeException('Test rollback');
        });
        try {
            ThanhDoOfficialDataSync::syncAll();
            $this->fail('Expected rollback');
        } catch (\RuntimeException $error) {
            $this->assertSame('Test rollback', $error->getMessage());
        }
        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseCount('site_settings', 0);
        $this->assertDatabaseCount('categories', 0);
    }
}
