<?php

namespace App\Services;

use App\Services\Documents\ArticleSanitizer;
use App\Services\Documents\DocumentValidator;
use DOMElement;
use DOMNode;
use DOMXPath;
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
            $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $result = match ($ext) {
                'docx' => $this->parseDocx($path, $title),
                'html', 'htm' => $this->parseHtmlFile($path, $title),
                'md', 'txt' => $this->parseMarkdownFile($path, $title),
            };
            $result['content'] = $this->sanitizer->clean($result['content'], $ext === 'docx');
            $text = html_entity_decode(strip_tags($result['content']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = trim(preg_replace('/[\s\p{Z}\p{Cf}]+/u', ' ', $text));
            if ($text === '' && ! preg_match('/<img\b[^>]*\bsrc="/i', $result['content'])) {
                throw new InvalidArgumentException('Tài liệu không có nội dung hợp lệ sau khi chuyển đổi.');
            }
            $result['excerpt'] = Str::limit($text, 240);
            $result['title'] = mb_substr(trim(strip_tags($result['title'])), 0, 255) ?: 'Bài viết';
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
        $dom = $this->validator->readXml($zip, 'word/document.xml');
        $imageMap = [];
        $linkMap = [];
        $firstThumbnail = null;
        $rels = 'word/_rels/document.xml.rels';
        if ($zip->locateName($rels) !== false) {
            $relsDom = $this->validator->readXml($zip, $rels);
            foreach ($relsDom->getElementsByTagName('Relationship') as $rel) {
                /** @var DOMElement $rel */
                $rId = $rel->getAttribute('Id');
                $type = $rel->getAttribute('Type');
                $target = $rel->getAttribute('Target');

                if (str_contains($type, '/image')) {
                    if (! preg_match('~^media/[^/\\\\]+\.(png|jpe?g|webp)$~iD', $target)) {
                        throw new InvalidArgumentException('DOCX chứa ảnh ngoài hoặc định dạng ảnh chưa hỗ trợ.');
                    }
                    $bytes = $zip->getFromName('word/'.$target, 10 * 1024 * 1024 + 1);
                    if (! $bytes || strlen($bytes) > 10 * 1024 * 1024) {
                        throw new InvalidArgumentException('Không đọc được ảnh hoặc ảnh vượt quá 10 MB.');
                    }
                    $imageMap[$rId] = $this->saveImage($bytes, strtolower(pathinfo($target, PATHINFO_EXTENSION)));
                    $firstThumbnail ??= $imageMap[$rId];
                } elseif (str_contains($type, '/hyperlink')) {
                    $linkMap[$rId] = $target;
                }
            }
        }

        $zip->close();
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $bodyNodes = $xpath->query('/w:document/w:body/*');
        $extractedTitle = null;
        $htmlBlocks = [];

        if ($bodyNodes) {
            foreach ($bodyNodes as $node) {
                if ($node->nodeName === 'w:p') {
                    $parsedPara = $this->parseDocxParagraph($node, $xpath, $imageMap, $linkMap);

                    // Bỏ qua đoạn hoàn toàn rỗng
                    if ($parsedPara['text'] === '' && ! $parsedPara['hasMedia']) {
                        continue;
                    }

                    // Tự động lấy dòng chữ đầu tiên làm Tiêu đề bài viết nếu chưa có
                    if ($extractedTitle === null && $parsedPara['text'] !== '' && mb_strlen($parsedPara['text']) <= 250) {
                        $extractedTitle = $parsedPara['text'];
                        // Nếu dòng đầu chỉ có chữ (không chứa ảnh), dùng làm title chính nên không lặp lại trong body
                        if (! $parsedPara['hasMedia']) {
                            continue;
                        }
                    }

                    $htmlBlocks[] = $parsedPara['html'];
                } elseif ($node->nodeName === 'w:tbl') {
                    $htmlBlocks[] = $this->parseDocxTable($node, $xpath, $imageMap, $linkMap);
                }
            }
        }

        return [
            'title' => $extractedTitle ?: $fallbackTitle,
            'content' => implode("\n", $htmlBlocks),
            'thumbnail' => $firstThumbnail,
        ];
    }

    /**
     * @return array{html: string, text: string, hasMedia: bool}
     */
    protected function parseDocxParagraph(DOMNode $pNode, DOMXPath $xpath, array $imageMap, array $linkMap): array
    {
        $styleVal = $xpath->evaluate('string(w:pPr/w:pStyle/@w:val)', $pNode);
        $alignVal = $xpath->evaluate('string(w:pPr/w:jc/@w:val)', $pNode);
        $bgFill = $xpath->evaluate('string(w:pPr/w:shd/@w:fill)', $pNode);
        $isList = $xpath->query('w:pPr/w:numPr', $pNode)->length > 0;

        $inlineStyles = [];
        if (in_array($alignVal, ['center', 'right', 'both', 'justify'], true)) {
            $inlineStyles[] = 'text-align:'.($alignVal === 'both' ? 'justify' : $alignVal);
        }
        if (preg_match('/^[a-f0-9]{6}$/iD', $bgFill) && strtolower($bgFill) !== 'ffffff') {
            $inlineStyles[] = 'background-color:#'.ltrim($bgFill, '#').';padding:1rem 1.25rem;border-radius:0.5rem;margin:1rem 0';
        }

        $innerHtml = '';
        $plainText = '';
        $hasMedia = false;

        foreach ($pNode->childNodes as $child) {
            if ($child->nodeName === 'w:r') {
                $run = $this->parseDocxRun($child, $xpath, $imageMap);
                $innerHtml .= $run['html'];
                $plainText .= $run['text'];
                if ($run['hasMedia']) {
                    $hasMedia = true;
                }
            } elseif ($child->nodeName === 'w:hyperlink') {
                $rId = $child instanceof DOMElement ? $child->getAttribute('r:id') : '';
                $href = $linkMap[$rId] ?? '#';
                $linkInner = '';
                foreach ($child->childNodes as $hChild) {
                    if ($hChild->nodeName === 'w:r') {
                        $run = $this->parseDocxRun($hChild, $xpath, $imageMap);
                        $linkInner .= $run['html'];
                        $plainText .= $run['text'];
                    }
                }
                $innerHtml .= '<a href="'.e($href).'" target="_blank" rel="noopener" class="text-[#003876] underline font-semibold">'.$linkInner.'</a>';
            }
        }

        $plainText = trim(preg_replace('/\s+/u', ' ', $plainText));
        $styleAttr = $inlineStyles ? ' style="'.implode(';', $inlineStyles).'"' : '';

        // Nhận diện cấp tiêu đề từ Word Style
        $tag = 'p';
        $sLower = strtolower($styleVal);
        if (str_contains($sLower, 'heading1') || str_contains($sLower, 'title') || $styleVal === '1') {
            $tag = 'h2';
        } elseif (str_contains($sLower, 'heading2') || $styleVal === '2') {
            $tag = 'h3';
        } elseif (str_contains($sLower, 'heading3') || $styleVal === '3') {
            $tag = 'h4';
        } elseif (str_contains($sLower, 'quote') || str_contains($sLower, 'intensequote')) {
            $tag = 'blockquote';
        }

        if ($isList) {
            $html = '<div class="tdu-docx-list-item"'.$styleAttr.'>• '.$innerHtml.'</div>';
        } else {
            $html = "<{$tag}{$styleAttr}>{$innerHtml}</{$tag}>";
        }

        return [
            'html' => $html,
            'text' => $plainText,
            'hasMedia' => $hasMedia,
        ];
    }

    /**
     * Phân tích một cụm chữ/ảnh <w:r> trong đoạn văn Word.
     *
     * @return array{html: string, text: string, hasMedia: bool}
     */
    protected function parseDocxRun(DOMNode $rNode, DOMXPath $xpath, array $imageMap): array
    {
        $isBold = $xpath->query('w:rPr/w:b[not(@w:val="0") and not(@w:val="false")]', $rNode)->length > 0;
        $isItalic = $xpath->query('w:rPr/w:i[not(@w:val="0") and not(@w:val="false")]', $rNode)->length > 0;
        $isUnderline = $xpath->query('w:rPr/w:u[not(@w:val="none")]', $rNode)->length > 0;
        $color = $xpath->evaluate('string(w:rPr/w:color/@w:val)', $rNode);
        $fontSizeHalfPt = (int) $xpath->evaluate('string(w:rPr/w:sz/@w:val)', $rNode);

        $textParts = [];
        foreach ($xpath->query('w:t | w:br | w:tab', $rNode) as $tNode) {
            if ($tNode->nodeName === 'w:br') {
                $textParts[] = '<br>';
            } elseif ($tNode->nodeName === 'w:tab') {
                $textParts[] = '&emsp;';
            } else {
                $textParts[] = e($tNode->textContent);
            }
        }

        $rawText = $xpath->evaluate('string(w:t)', $rNode);
        $html = implode('', $textParts);
        $hasMedia = false;

        // Kiểm tra hình ảnh nhúng (<a:blip r:embed="rId..."/>)
        foreach ($xpath->query('.//a:blip', $rNode) as $blip) {
            /** @var DOMElement $blip */
            $embedId = $blip->getAttribute('r:embed');
            if ($embedId && isset($imageMap[$embedId])) {
                $imgUrl = asset('storage/'.$imageMap[$embedId]);
                $html .= '<figure class="my-5 text-center"><img src="'.e($imgUrl).'" alt="Hình ảnh bài viết" class="mx-auto rounded-lg shadow-sm max-w-full h-auto border border-slate-200" loading="lazy"></figure>';
                $hasMedia = true;
            }
        }

        if ($html !== '' && ! $hasMedia) {
            $spanStyles = [];
            if (preg_match('/^[a-f0-9]{6}$/iD', $color) && $color !== '000000') {
                $spanStyles[] = 'color:#'.ltrim($color, '#');
            }
            if ($fontSizeHalfPt >= 32) {
                $spanStyles[] = 'font-size:'.round($fontSizeHalfPt / 2).'pt;line-height:1.35';
            }
            if ($spanStyles) {
                $html = '<span style="'.implode(';', $spanStyles).'">'.$html.'</span>';
            }
            if ($isUnderline) {
                $html = '<u>'.$html.'</u>';
            }
            if ($isItalic) {
                $html = '<em>'.$html.'</em>';
            }
            if ($isBold) {
                $html = '<strong>'.$html.'</strong>';
            }
        }

        return [
            'html' => $html,
            'text' => $rawText,
            'hasMedia' => $hasMedia,
        ];
    }

    /**
     * Phân tích bảng biểu <w:tbl> trong Word, giữ nguyên gộp ô (colspan), màu nền ô và căn chỉnh.
     */
    protected function parseDocxTable(DOMNode $tblNode, DOMXPath $xpath, array $imageMap, array $linkMap): string
    {
        $rowsHtml = [];
        $rowIndex = 0;

        foreach ($xpath->query('w:tr', $tblNode) as $trNode) {
            $cellsHtml = [];
            foreach ($xpath->query('w:tc', $trNode) as $tcNode) {
                $colSpan = (int) $xpath->evaluate('string(w:tcPr/w:gridSpan/@w:val)', $tcNode);
                $bgFill = $xpath->evaluate('string(w:tcPr/w:shd/@w:fill)', $tcNode);

                $cellInner = [];
                foreach ($xpath->query('w:p', $tcNode) as $pNode) {
                    $parsed = $this->parseDocxParagraph($pNode, $xpath, $imageMap, $linkMap);
                    $cellInner[] = $parsed['html'];
                }

                $attrs = '';
                if ($colSpan > 1) {
                    $attrs .= ' colspan="'.$colSpan.'"';
                }
                $cellStyles = ['padding:0.65rem 0.85rem', 'border:1px solid #cbd5e1', 'vertical-align:top'];
                if (preg_match('/^[a-f0-9]{6}$/iD', $bgFill) && strtolower($bgFill) !== 'ffffff') {
                    $cellStyles[] = 'background-color:#'.ltrim($bgFill, '#');
                } elseif ($rowIndex === 0) {
                    $cellStyles[] = 'background-color:#f1f5f9;font-weight:700;color:#003876';
                }
                $attrs .= ' style="'.implode(';', $cellStyles).'"';

                $tag = $rowIndex === 0 ? 'th' : 'td';
                $cellsHtml[] = "<{$tag}{$attrs}>".implode('', $cellInner)."</{$tag}>";
            }
            $rowsHtml[] = '<tr>'.implode('', $cellsHtml).'</tr>';
            $rowIndex++;
        }

        return '<div class="overflow-x-auto my-6"><table style="width:100%;border-collapse:collapse;border:1px solid #cbd5e1;"><tbody>'
            .implode('', $rowsHtml)
            .'</tbody></table></div>';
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
