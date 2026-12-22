<?php

namespace App\Services\Documents;

use App\Models\Post;
use DOMDocument;
use Illuminate\Support\Str;

final class ArticlePreview
{
    public function __construct(private readonly ArticleSanitizer $sanitizer) {}

    public function safeContent(string $html): string
    {
        if (preg_match('~^<div class="tdu-imported-article tdu-layout-(freeform|academic|standard)" data-imported-layout="(freeform_full|academic_box|standard)">(.*)</div>$~sD', trim($html), $match)) {
            $layout = ['freeform_full' => 'freeform', 'academic_box' => 'academic', 'standard' => 'standard'][$match[2]];

            return '<div class="tdu-imported-article tdu-layout-'.$layout.'" data-imported-layout="'.$match[2].'">'
                .$this->sanitizer->clean($match[3], true).'</div>';
        }

        return $this->sanitizer->clean($html, true);
    }

    public function thumbnailOptions(Post $post): array
    {
        $options = [];
        if ($post->thumbnail && $this->imageUrl($post->thumbnail)) {
            $options[$post->thumbnail] = 'Ảnh đại diện hiện tại';
        }

        $dom = new DOMDocument;
        if (blank($post->content) || strlen($post->content) > DocumentValidator::MAX_TEXT_BYTES) {
            return $options;
        }
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$post->content, LIBXML_NONET);
        $number = 0;
        foreach ($dom->getElementsByTagName('img') as $image) {
            $path = parse_url($image->getAttribute('src'), PHP_URL_PATH);
            if (! is_string($path) || ! preg_match('~/storage/(posts/imported/\d{6}/[a-zA-Z0-9]+\.(?:jpg|png|webp))$~D', $path, $match)) {
                continue;
            }
            if (isset($options[$match[1]])) {
                continue;
            }
            $number++;
            $alt = trim($image->getAttribute('alt'));
            $options[$match[1]] = 'Ảnh '.$number.($alt ? ' – '.Str::limit($alt, 60) : '');
            if ($number >= 50) {
                break;
            }
        }

        return $options;
    }

    public function imageUrl(?string $thumbnail): ?string
    {
        if (! $thumbnail) {
            return null;
        }
        if (filter_var($thumbnail, FILTER_VALIDATE_URL) && in_array(parse_url($thumbnail, PHP_URL_SCHEME), ['https', 'http'], true)) {
            return $thumbnail;
        }
        if (preg_match('~^[a-zA-Z0-9_./-]+$~D', $thumbnail) && ! str_starts_with($thumbnail, '/') && ! str_contains($thumbnail, '..')) {
            return asset('storage/'.$thumbnail);
        }

        return null;
    }
}
