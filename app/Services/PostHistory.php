<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class PostHistory
{
    public function restoreVersion(User $actor, Post $post, int $revisionId): bool
    {
        return DB::transaction(function () use ($actor, $post, $revisionId): bool {
            $fresh = Post::whereKey($post->getKey())->lockForUpdate()->firstOrFail();
            Gate::forUser($actor)->authorize('update', $fresh);
            $revision = $fresh->revisions()->findOrFail($revisionId);
            $data = Arr::only($revision->snapshot, [
                'title', 'excerpt', 'content', 'thumbnail', 'category_id',
                'is_featured', 'seo_title', 'seo_description', 'og_image',
            ]);
            if (isset($data['category_id']) && ! Category::whereKey($data['category_id'])->exists()) {
                unset($data['category_id']);
            }

            $fresh->fill([...$data, 'status' => 'draft', 'published_at' => null]);
            if (! $fresh->isDirty(PostRevision::FIELDS)) {
                return false;
            }

            $fresh->restoringRevisionId = $revision->id;
            $fresh->saveOrFail();
            $post->setRawAttributes($fresh->getAttributes(), true);

            return true;
        });
    }
}
