<?php

namespace App\Services;

use App\Services\Documents\ArticleSanitizer;
use App\Services\Documents\DocumentValidator;
use App\Services\Documents\DocxParser;
use App\Services\Documents\ImportFingerprints;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;
use Throwable;

class DocumentArticleImporter
{
    private array $images = [];

    private int $imageBytes = 0;

    public function __construct(
        private readonly DocumentValidator $validator,
        private readonly ArticleSanitizer $sanitizer,
    ) {}

    public function import(UploadedFile $file, string $layoutStyle = 'freeform_full'): array
    {
        $this->images = [];
        $this->imageBytes = 0;
        try {
            $ext = $this->validator->validate($file);
            $path = $file->getRealPath();
            $sourceHash = hash_file('sha256', $path);
            if ($sourceHash === false) {
                throw new RuntimeException('Không đọc được dấu vân tay tài liệu.');
            }
            $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $result = match ($ext) {
                'docx' => $this->parseDocx($path, $title),
                'html', 'htm' => $this->parseHtmlFile($path, $title),
                'md', 'txt' => $this->parseMarkdownFile($path, $title),
            };
            $result['content'] = $this->sanitizer->clean($result['content'], $ext === 'docx');
            $text = html_entity_decode(strip_tags(preg_replace('~</(?:p|h[1-6]|li|td|th|figcaption|div|blockquote)>|<br\s*/?>~i', '$0 ', $result['content'])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = trim(preg_replace('/[\s\p{Z}\p{Cf}]+/u', ' ', $text));
            if ($text === '' && ! preg_match('/<img\b[^>]*\bsrc="/i', $result['content'])) {
                throw new InvalidArgumentException('Tài liệu không có nội dung hợp lệ sau khi chuyển đổi.');
            }
            $result['excerpt'] = Str::limit($this->excerpt($result['content'], $text), 240);
            $result['title'] = mb_substr(trim(strip_tags($result['title'])), 0, 255) ?: 'Bài viết';
            $result['seo_title'] = Str::limit($result['title'], 60);
            $result['seo_description'] = Str::limit($result['excerpt'], 160);
            $result['warnings'] ??= [];
            $result['import_source_hash'] = $sourceHash;
            $result['import_content_hash'] = ImportFingerprints::content($result['title'], $result['content']);
            $layouts = [
                'academic_box' => 'academic',
                'standard' => 'standard',
                'freeform_full' => 'freeform',
            ];
            if (! isset($layouts[$layoutStyle])) {
                throw new InvalidArgumentException('Bố cục không hợp lệ.');
            }
            $result['content'] = '<div class="tdu-imported-article tdu-layout-'.$layouts[$layoutStyle]
                .'" data-imported-layout="'.$layoutStyle.'">'.$result['content'].'</div>';

            return $result;
        } catch (Throwable $error) {
            $this->discardImages();
            throw $error;
        } finally {
            if ($file instanceof TemporaryUploadedFile) {
                DocumentValidator::removeTemporaryFile($file);
            }
        }
    }

    private function excerpt(string $html, string $fallback): string
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//p[not(ancestor::table or ancestor::figure or ancestor::li)]') as $paragraph) {
            $text = trim(preg_replace('/[\s\p{Z}\p{Cf}]+/u', ' ', $paragraph->textContent));
            if (mb_strlen($text) >= 40) {
                return $text;
            }
        }

        return $fallback;
    }

    public function discardImages(): void
    {
        if ($this->images) {
            Storage::disk('public')->delete($this->images);
            $this->images = [];
        }
    }

    private function saveImage(string $bytes, string $extension): string
    {
        $this->imageBytes += strlen($bytes);
        if (count($this->images) >= 50 || $this->imageBytes > 50 * 1024 * 1024) {
            throw new InvalidArgumentException('Tối đa 50 ảnh và 50 MB ảnh trong một bài.');
        }

        $info = @getimagesizefromstring($bytes);
        $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $detected = $allowed[$info[2] ?? 0] ?? null;
        if (! $detected || $detected !== ($extension === 'jpeg' ? 'jpg' : $extension)
            || $info[0] * $info[1] > 25000000 || min($info[0], $info[1]) < 1
            || (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes) !== $info['mime']) {
            throw new InvalidArgumentException('Ảnh không hợp lệ. Dùng JPEG, PNG hoặc WebP tối đa 25 megapixel.');
        }

        $path = 'posts/imported/'.date('Ym').'/'.Str::random(32).'.'.$detected;
        $this->images[] = $path;
        if (! Storage::disk('public')->put($path, $bytes)) {
            throw new RuntimeException('Không lưu được ảnh bài viết.');
        }

        return $path;
    }

    protected function parseDocx(string $filePath, string $fallbackTitle): array
    {
        $zip = $this->validator->openWord($filePath);
        try {
            return (new DocxParser($this->validator, $zip, $this->saveImage(...)))->parse($fallbackTitle);
        } finally {
            $zip->close();
        }
    }

    protected function parseHtmlFile(string $filePath, string $fallbackTitle): array
    {
        $rawHtml = file_get_contents($filePath);
        $firstThumbnail = null;
        $rawHtml = preg_replace_callback(
            '~\bsrc=["\x27]data:image/([^;,]+);base64,([^"\x27]+)["\x27]~i',
            function (array $matches) use (&$firstThumbnail) {
                $binary = base64_decode($matches[2], true);
                if (! $binary) {
                    throw new InvalidArgumentException('Không đọc được ảnh nhúng trong HTML.');
                }
                $path = $this->saveImage($binary, strtolower($matches[1]));
                $firstThumbnail ??= $path;

                return 'src="'.e(asset('storage/'.$path)).'"';
            },
            $rawHtml
        ) ?? '';

        $title = $fallbackTitle;
        if (preg_match('/<h1[^>]*>(.*?)<\/h1>/is', $rawHtml, $h1Match)) {
            $cleanH1 = trim(strip_tags($h1Match[1]));
            if ($cleanH1 !== '') {
                $title = html_entity_decode($cleanH1, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                // Bỏ thẻ H1 đầu tiên để không bị lặp với tiêu đề bài viết trên web
                $rawHtml = preg_replace('/<h1[^>]*>.*?<\/h1>/is', '', $rawHtml, 1) ?? $rawHtml;
            }
        } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/is', $rawHtml, $titleMatch)) {
            $cleanTitle = trim(strip_tags($titleMatch[1]));
            if ($cleanTitle !== '') {
                $title = html_entity_decode($cleanTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return [
            'title' => $title,
            'content' => $rawHtml,
            'thumbnail' => $firstThumbnail,
        ];
    }

    protected function parseMarkdownFile(string $filePath, string $fallbackTitle): array
    {
        $rawMd = (string) @file_get_contents($filePath);
        $title = $fallbackTitle;

        if (preg_match('/^#\s+(.+)$/m', $rawMd, $m)) {
            $title = trim($m[1]);
            $rawMd = preg_replace('/^#\s+.+$/m', '', $rawMd, 1) ?? $rawMd;
        }

        $html = Str::markdown($rawMd, [
            'html_input' => 'strip',
            'max_nesting_level' => 30,
            'allow_unsafe_links' => false,
        ]);

        return [
            'title' => $title,
            'content' => $html,
            'thumbnail' => null,
        ];
    }
}
