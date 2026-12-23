<?php

namespace App\Observers;

use App\Enums\PostPublicationState;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\User;
use App\Services\AdminAudit;
use Illuminate\Support\Arr;

class PostHistoryObserver
{
    public function created(Post $post): void
    {
        $event = $post->import_source_hash || str_contains($post->content, 'data-imported-layout=') ? 'imported' : 'created';
        $revision = $this->record($post, $event, PostRevision::FIELDS);
        $state = $post->publicationState();
        if (in_array($state, [PostPublicationState::Published, PostPublicationState::Scheduled], true)) {
            app(AdminAudit::class)->record('post.'.$state->value, $post, ['status', 'published_at'], ['revision_id' => $revision->id]);
        }
    }

    public function updating(Post $post): void
    {
        if (! $post->isDirty('deleted_at') && $post->isDirty(PostRevision::FIELDS)) {
            $this->ensureBaseline($post);
        }
    }

    public function updated(Post $post): void
    {
        if ($post->wasChanged('deleted_at')) {
            return;
        }
        $fields = array_values(array_intersect(PostRevision::FIELDS, array_keys($post->getChanges())));
        if ($fields === []) {
            return;
        }

        $event = 'updated';
        if ($post->restoringRevisionId) {
            $event = 'version_restored';
        } elseif ($post->wasChanged(['status', 'published_at'])) {
            $event = match ($post->publicationState()) {
                PostPublicationState::Published => 'published',
                PostPublicationState::Scheduled => 'scheduled',
                PostPublicationState::Draft => 'draft',
                PostPublicationState::Archived => 'archived',
                default => 'updated',
            };
        }
        $this->record($post, $event, $fields);
    }

    public function deleting(Post $post): void
    {
        if (! $post->isForceDeleting()) {
            $this->ensureBaseline($post);
        }
    }

    public function deleted(Post $post): void
    {
        if (! $post->isForceDeleting()) {
            $this->record($post, 'trashed', []);
        }
    }

    public function restored(Post $post): void
    {
        $this->record($post, 'restored', ['status', 'published_at']);
    }

    public function forceDeleted(Post $post): void
    {
        app(AdminAudit::class)->record('post.purged', $post);
    }

    private function ensureBaseline(Post $post): void
    {
        if (! $post->revisions()->exists()) {
            $this->snapshot($post, 'baseline', [], null);
        }
    }

    private function record(Post $post, string $event, array $fields): PostRevision
    {
        $actor = auth()->user();
        $revision = $this->snapshot($post, $event, $fields, $actor instanceof User && $actor->isAdmin() ? $actor : null);
        app(AdminAudit::class)->record('post.'.$event, $post, $fields, [
            'revision_id' => $revision->id,
            'restored_from_id' => $revision->restored_from_id,
        ]);

        return $revision;
    }

    private function snapshot(Post $post, string $event, array $fields, ?User $actor): PostRevision
    {
        $stored = Post::withTrashed()->findOrFail($post->getKey());

        return $post->revisions()->create([
            'actor_id' => $actor?->id,
            'actor_name' => $actor?->name,
            'event' => $event,
            'snapshot' => Arr::only($stored->getAttributes(), PostRevision::FIELDS),
            'changed_fields' => $fields,
            'restored_from_id' => $event === 'version_restored' ? $post->restoringRevisionId : null,
            'created_at' => now(),
        ]);
    }
}
