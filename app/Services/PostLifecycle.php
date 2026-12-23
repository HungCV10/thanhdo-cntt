<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use App\Services\Documents\ArticlePreview;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

final class PostLifecycle
{
    public function archive(User $actor, Post $post): bool
    {
        return $this->transition($actor, $post, 'archived');
    }

    public function returnToDraft(User $actor, Post $post): bool
    {
        return $this->transition($actor, $post, 'draft');
    }

    private function transition(User $actor, Post $post, string $status): bool
    {
        return DB::transaction(function () use ($actor, $post, $status): bool {
            $fresh = Post::whereKey($post->getKey())->lockForUpdate()->firstOrFail();
            Gate::forUser($actor)->authorize('update', $fresh);
            if ($fresh->status === $status) {
                return false;
            }
            $attributes = ['status' => $status];
            if ($status === 'draft') {
                $attributes['published_at'] = null;
            }
            $fresh->update($attributes);
            $post->setRawAttributes($fresh->getAttributes(), true);

            return true;
        });
    }

    public function preparePublication(string $html, string $field = 'data.content'): string
    {
        try {
            $content = app(ArticlePreview::class)->safeContent($html);
        } catch (InvalidArgumentException $error) {
            throw ValidationException::withMessages([$field => $error->getMessage()]);
        }
        $text = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (trim(preg_replace('/[\s\p{Z}\p{Cf}]+/u', ' ', $text)) === '' && ! preg_match('/<img\b[^>]*\bsrc="/i', $content)) {
            throw ValidationException::withMessages([$field => 'Bài chưa có nội dung hợp lệ để xuất bản.']);
        }

        return $content;
    }
}
