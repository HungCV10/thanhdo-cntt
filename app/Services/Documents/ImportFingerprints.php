<?php

namespace App\Services\Documents;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;

final class ImportFingerprints
{
    public static function content(string $title, string $html): string
    {
        // Bố cục và tên ảnh được sinh ngẫu nhiên không quyết định hai tài liệu có trùng nhau.
        if (preg_match('~^<div class="tdu-imported-article tdu-layout-[a-z]+" data-imported-layout="[a-z_]+">(.*)</div>$~sD', trim($html), $match)) {
            $html = $match[1];
        }

        $html = preg_replace_callback('~\bsrc="([^"]+)"~i', static function (array $match): string {
            $path = parse_url(html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), PHP_URL_PATH);
            if (! is_string($path) || ! preg_match('~/storage/(posts/imported/\d{6}/[a-zA-Z0-9]+\.(?:jpg|png|webp))$~D', $path, $parts)) {
                return $match[0];
            }

            $disk = Storage::disk('public');
            if (! $disk->exists($parts[1])) {
                return $match[0];
            }
            $hash = hash_file('sha256', $disk->path($parts[1]));

            return $hash ? 'src="sha256:'.$hash.'"' : $match[0];
        }, $html) ?? $html;

        return hash('sha256', trim($title)."\n".trim(str_replace("\r\n", "\n", $html)));
    }

    public static function findDuplicate(array $parsed, ?int $exceptId = null): ?Post
    {
        $query = Post::withTrashed()->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId));
        $match = (clone $query)->where(function ($query) use ($parsed): void {
            $query->where('import_source_hash', $parsed['import_source_hash'])
                ->orWhere('import_content_hash', $parsed['import_content_hash']);
        })->first();
        if ($match) {
            return $match;
        }

        // Các bài đã có trước migration hoặc được nhập nhanh có thể chưa có dấu vân tay.
        foreach ($query->where('title', $parsed['title'])->cursor() as $post) {
            if (self::content($post->title, $post->content) === $parsed['import_content_hash']) {
                return $post;
            }
        }

        return null;
    }
}
