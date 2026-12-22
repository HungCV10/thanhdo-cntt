<?php

namespace App\Services\Documents;

use App\Models\Post;
use App\Services\DocumentArticleImporter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

final class ImportDraft
{
    public function __construct(private readonly DocumentArticleImporter $importer) {}

    public function create(UploadedFile $file, int $author, int $category, string $layout, bool $featured): Post
    {
        $parsed = $this->importer->import($file, $layout);
        try {
            $base = Str::slug($parsed['title']) ?: 'bai-viet-'.Str::lower(Str::random(6));
            $slug = $base;
            for ($suffix = 1; Post::where('slug', $slug)->exists(); $suffix++) {
                $slug = $base.'-'.$suffix;
            }

            return Post::create([
                ...$parsed,
                'slug' => $slug,
                'category_id' => $category,
                'user_id' => $author,
                'status' => 'draft',
                'is_featured' => $featured,
                'published_at' => null,
            ]);
        } catch (Throwable $error) {
            $this->importer->discardImages();
            throw $error;
        }
    }
}
