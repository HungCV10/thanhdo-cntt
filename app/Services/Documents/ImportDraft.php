<?php

namespace App\Services\Documents;

use App\Models\Post;
use App\Services\DocumentArticleImporter;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

final class ImportDraft
{
    public function __construct(private readonly DocumentArticleImporter $importer) {}

    public static function uniqueSlug(string $title): string
    {
        $base = rtrim(Str::substr(Str::slug($title), 0, 240), '-') ?: 'bai-viet-'.Str::lower(Str::random(6));
        $slug = $base;
        for ($suffix = 1; Post::withTrashed()->where('slug', $slug)->exists(); $suffix++) {
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }

    public function create(UploadedFile $file, int $author, int $category, string $layout, bool $featured, ?array &$warnings = null): Post
    {
        $parsed = $this->importer->import($file, $layout);
        $warnings = $parsed['warnings'];
        unset($parsed['warnings']);
        try {
            if ($duplicate = ImportFingerprints::findDuplicate($parsed)) {
                throw new DuplicateImport($duplicate);
            }

            for ($attempt = 1; $attempt <= 3; $attempt++) {
                try {
                    return Post::create([
                        ...$parsed,
                        'slug' => self::uniqueSlug($parsed['title']),
                        'category_id' => $category,
                        'user_id' => $author,
                        'status' => 'draft',
                        'is_featured' => $featured,
                        'published_at' => null,
                    ]);
                } catch (UniqueConstraintViolationException $error) {
                    if ($duplicate = ImportFingerprints::findDuplicate($parsed)) {
                        throw new DuplicateImport($duplicate);
                    }
                    if ($attempt === 3) {
                        throw $error;
                    }
                }
            }
        } catch (Throwable $error) {
            $this->importer->discardImages();
            throw $error;
        }
    }
}
