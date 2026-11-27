<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * DocumentArticleImporter
 *
 * Chuyển đổi file bài viết do Giảng viên gửi (.docx, .html, .htm, .md)
 * thành dữ liệu bài viết (title, excerpt, thumbnail, content HTML giữ nguyên bố cục riêng).
 */
class DocumentArticleImporter
{
    /**
     * Import một file từ đường dẫn tuyệt đối hoặc đường dẫn trên disk 'public'.
     *
     * @param  string  $storageRelativePath  Đường dẫn tương đối trên disk 'public'
     * @param  string  $layoutStyle          'freeform_full' | 'academic_box' | 'standard'
     * @return array{title: string, excerpt: string, content: string, thumbnail: ?string}
     */
    public function importFromPublicDisk(string $storageRelativePath, string $layoutStyle = 'freeform_full'): array
    {
        $fullPath = Storage::disk('public')->path($storageRelativePath);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $fallbackTitle = pathinfo($fullPath, PATHINFO_FILENAME);

        $result = match ($ext) {
            'docx' => $this->parseDocx($fullPath, $fallbackTitle),
            'html', 'htm' => $this->parseHtmlFile($fullPath, $fallbackTitle),
            'md', 'txt' => $this->parseMarkdownFile($fullPath, $fallbackTitle),
            default => [
                'title'     => $fallbackTitle,
                'excerpt'   => '',
                'content'   => '<p>' . nl2br(e((string) @file_get_contents($fullPath))) . '</p>',
                'thumbnail' => null,
            ],
        };

        // Bọc nội dung trong wrapper bố cục linh hoạt để frontend nhận diện và giữ nguyên định dạng riêng
        $wrapperClass = match ($layoutStyle) {
            'academic_box'  => 'tdu-imported-article tdu-layout-academic',
            'standard'      => 'tdu-imported-article tdu-layout-standard',
            default         => 'tdu-imported-article tdu-layout-freeform',
        };

        $result['content'] = '<div class="' . $wrapperClass . '" data-imported-layout="' . e($layoutStyle) . '">'
            . $result['content']
            . '</div>';

        return $result;
    }

    /**
     * Phân tích file Microsoft Word (.docx):
     * - Trích xuất toàn bộ hình ảnh nhúng trong word/media/* sang storage/app/public/posts/imported/
     * - Giữ nguyên bố cục từng bài: căn lề trái/giữa/phải/đều, màu chữ, tô sáng, khung nền, bảng biểu (tables), danh sách, hình ảnh đúng vị trí.
     */
    protected function parseDocx(string $filePath, string $fallbackTitle): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [
                'title'     => $fallbackTitle,
                'excerpt'   => '',
                'content'   => '<p>Không thể mở tệp Word (.docx).</p>',
                'thumbnail' => null,
            ];
        }

        // 1. Đọc bảng ánh xạ quan hệ (word/_rels/document.xml.rels) để lấy hình ảnh và hyperlink
        $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
        $imageMap = []; // rId => relative storage path
        $linkMap = [];  // rId => external URL
        $firstThumbnail = null;

        if ($relsXml) {
            $relsDom = new DOMDocument();
            @$relsDom->loadXML($relsXml);
            foreach ($relsDom->getElementsByTagName('Relationship') as $rel) {
                /** @var DOMElement $rel */
                $rId = $rel->getAttribute('Id');
                $type = $rel->getAttribute('Type');
                $target = $rel->getAttribute('Target');

                if (str_contains($type, '/image')) {
                    $zipMediaPath = 'word/' . ltrim(str_replace('\\', '/', $target), '/');
                    $imageBinary = $zip->getFromName($zipMediaPath);
                    if ($imageBinary !== false) {
                        $imgExt = strtolower(pathinfo($zipMediaPath, PATHINFO_EXTENSION)) ?: 'png';
                        $savedRelativePath = 'posts/imported/' . date('Ym') . '/' . Str::random(16) . '.' . $imgExt;
                        Storage::disk('public')->put($savedRelativePath, $imageBinary);
                        $imageMap[$rId] = $savedRelativePath;

                        if ($firstThumbnail === null) {
                            $firstThumbnail = $savedRelativePath;
                        }
                    }
                } elseif (str_contains($type, '/hyperlink')) {
                    $linkMap[$rId] = $target;
                }
            }
        }

        // 2. Đọc nội dung chính word/document.xml
        $docXml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! $docXml) {
            return [
                'title'     => $fallbackTitle,
                'excerpt'   => '',
                'content'   => '',
                'thumbnail' => $firstThumbnail,
            ];
        }

        $dom = new DOMDocument();
        @$dom->loadXML($docXml);
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $bodyNodes = $xpath->query('//w:body/*');
        $extractedTitle = null;
        $extractedExcerpt = null;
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

                    // Tự động lấy đoạn văn đầu tiên đủ dài làm Tóm tắt (Excerpt)
                    if ($extractedExcerpt === null && mb_strlen($parsedPara['text']) >= 40) {
                        $extractedExcerpt = Str::limit($parsedPara['text'], 260);
                    }

                    $htmlBlocks[] = $parsedPara['html'];
                } elseif ($node->nodeName === 'w:tbl') {
                    $htmlBlocks[] = $this->parseDocxTable($node, $xpath, $imageMap, $linkMap);
                }
            }
        }

        return [
            'title'     => $extractedTitle ?: $fallbackTitle,
            'excerpt'   => $extractedExcerpt ?: '',
            'content'   => implode("\n", $htmlBlocks),
            'thumbnail' => $firstThumbnail,
        ];
    }

    /**
     * Phân tích một đoạn văn <w:p> trong Word kèm đầy đủ định dạng căn lề, màu nền, tiêu đề, danh sách, ảnh.
     *
     * @return array{html: string, text: string, hasMedia: bool}
     */
    protected function parseDocxParagraph(DOMNode $pNode, DOMXPath $xpath, array $imageMap, array $linkMap): array
    {
        $styleVal = $xpath->evaluate('string(w:pPr/w:pStyle/@w:val)', $pNode);
        $alignVal = $xpath->evaluate('string(w:pPr/w:jc/@w:val)', $pNode);
        $bgFill   = $xpath->evaluate('string(w:pPr/w:shd/@w:fill)', $pNode);
        $isList   = $xpath->query('w:pPr/w:numPr', $pNode)->length > 0;

        $inlineStyles = [];
        if (in_array($alignVal, ['center', 'right', 'both', 'justify'], true)) {
            $inlineStyles[] = 'text-align:' . ($alignVal === 'both' ? 'justify' : $alignVal);
        }
        if ($bgFill && strtolower($bgFill) !== 'auto' && strtolower($bgFill) !== 'ffffff') {
            $inlineStyles[] = 'background-color:#' . ltrim($bgFill, '#') . ';padding:1rem 1.25rem;border-radius:0.5rem;margin:1rem 0';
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
                $innerHtml .= '<a href="' . e($href) . '" target="_blank" rel="noopener" class="text-[#003876] underline font-semibold">' . $linkInner . '</a>';
            }
        }

        $plainText = trim(preg_replace('/\s+/u', ' ', $plainText));
        $styleAttr = $inlineStyles ? ' style="' . implode(';', $inlineStyles) . '"' : '';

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
            $html = '<div class="tdu-docx-list-item"' . $styleAttr . '>• ' . $innerHtml . '</div>';
        } else {
            $html = "<{$tag}{$styleAttr}>{$innerHtml}</{$tag}>";
        }

        return [
            'html'     => $html,
            'text'     => $plainText,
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
        $isBold      = $xpath->query('w:rPr/w:b[not(@w:val="0") and not(@w:val="false")]', $rNode)->length > 0;
        $isItalic    = $xpath->query('w:rPr/w:i[not(@w:val="0") and not(@w:val="false")]', $rNode)->length > 0;
        $isUnderline = $xpath->query('w:rPr/w:u[not(@w:val="none")]', $rNode)->length > 0;
        $color       = $xpath->evaluate('string(w:rPr/w:color/@w:val)', $rNode);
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
                $imgUrl = asset('storage/' . $imageMap[$embedId]);
                $html .= '<figure class="my-5 text-center"><img src="' . e($imgUrl) . '" alt="Hình ảnh bài viết" class="mx-auto rounded-lg shadow-sm max-w-full h-auto border border-slate-200" loading="lazy"></figure>';
                $hasMedia = true;
            }
        }

        if ($html !== '' && ! $hasMedia) {
            $spanStyles = [];
            if ($color && strtolower($color) !== 'auto' && strtolower($color) !== '000000') {
                $spanStyles[] = 'color:#' . ltrim($color, '#');
            }
            if ($fontSizeHalfPt >= 32) {
                $spanStyles[] = 'font-size:' . round($fontSizeHalfPt / 2) . 'pt;line-height:1.35';
            }
            if ($spanStyles) {
                $html = '<span style="' . implode(';', $spanStyles) . '">' . $html . '</span>';
            }
            if ($isUnderline) {
                $html = '<u>' . $html . '</u>';
            }
            if ($isItalic) {
                $html = '<em>' . $html . '</em>';
            }
            if ($isBold) {
                $html = '<strong>' . $html . '</strong>';
            }
        }

        return [
            'html'     => $html,
            'text'     => $rawText,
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
                $bgFill  = $xpath->evaluate('string(w:tcPr/w:shd/@w:fill)', $tcNode);

                $cellInner = [];
                foreach ($xpath->query('w:p', $tcNode) as $pNode) {
                    $parsed = $this->parseDocxParagraph($pNode, $xpath, $imageMap, $linkMap);
                    $cellInner[] = $parsed['html'];
                }

                $attrs = '';
                if ($colSpan > 1) {
                    $attrs .= ' colspan="' . $colSpan . '"';
                }
                $cellStyles = ['padding:0.65rem 0.85rem', 'border:1px solid #cbd5e1', 'vertical-align:top'];
                if ($bgFill && strtolower($bgFill) !== 'auto' && strtolower($bgFill) !== 'ffffff') {
                    $cellStyles[] = 'background-color:#' . ltrim($bgFill, '#');
                } elseif ($rowIndex === 0) {
                    $cellStyles[] = 'background-color:#f1f5f9;font-weight:700;color:#003876';
                }
                $attrs .= ' style="' . implode(';', $cellStyles) . '"';

                $tag = $rowIndex === 0 ? 'th' : 'td';
                $cellsHtml[] = "<{$tag}{$attrs}>" . implode('', $cellInner) . "</{$tag}>";
            }
            $rowsHtml[] = '<tr>' . implode('', $cellsHtml) . '</tr>';
            $rowIndex++;
        }

        return '<div class="overflow-x-auto my-6"><table style="width:100%;border-collapse:collapse;border:1px solid #cbd5e1;"><tbody>'
            . implode('', $rowsHtml)
            . '</tbody></table></div>';
    }

    /**
     * Phân tích file HTML (.html / .htm) do Giảng viên xuất từ Word/Google Docs/Canva hoặc tự thiết kế.
     * Giữ nguyên toàn bộ bố cục riêng (CSS, chia cột, hộp màu, bảng biểu) và tự động tách ảnh base64 ra file.
     */
    protected function parseHtmlFile(string $filePath, string $fallbackTitle): array
    {
        $rawHtml = (string) @file_get_contents($filePath);
        if (trim($rawHtml) === '') {
            return [
                'title'     => $fallbackTitle,
                'excerpt'   => '',
                'content'   => '',
                'thumbnail' => null,
            ];
        }

        $firstThumbnail = null;

        // Chuyển đổi ảnh data:image/...;base64 thành file thực trong storage/app/public/posts/imported
        $rawHtml = preg_replace_callback(
            '/src=["\']data:image\/(png|jpe?g|gif|webp|svg\+xml);base64,([^"\']+)["\']/i',
            function (array $matches) use (&$firstThumbnail) {
                $ext = $matches[1] === 'svg+xml' ? 'svg' : ($matches[1] === 'jpeg' ? 'jpg' : $matches[1]);
                $binary = base64_decode($matches[2]);
                if ($binary === false) {
                    return $matches[0];
                }
                $savedPath = 'posts/imported/' . date('Ym') . '/' . Str::random(16) . '.' . $ext;
                Storage::disk('public')->put($savedPath, $binary);
                if ($firstThumbnail === null) {
                    $firstThumbnail = $savedPath;
                }
                return 'src="' . asset('storage/' . $savedPath) . '"';
            },
            $rawHtml
        ) ?? $rawHtml;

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

        // Lấy các khối <style> (nếu có) và phần <body> để giữ nguyên bố cục thiết kế riêng
        $styles = '';
        if (preg_match_all('/<style[^>]*>.*?<\/style>/is', $rawHtml, $styleMatches)) {
            $styles = implode("\n", $styleMatches[0]);
        }

        if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $rawHtml, $bodyMatch)) {
            $bodyHtml = $bodyMatch[1];
        } else {
            $bodyHtml = $rawHtml;
        }

        $plainExcerpt = trim(preg_replace('/\s+/u', ' ', strip_tags($bodyHtml)));
        $excerpt = Str::limit(html_entity_decode($plainExcerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8'), 240);

        return [
            'title'     => $title,
            'excerpt'   => $excerpt,
            'content'   => $styles . "\n" . $bodyHtml,
            'thumbnail' => $firstThumbnail,
        ];
    }

    /**
     * Phân tích file Markdown (.md / .txt), hỗ trợ cả HTML nhúng trong Markdown.
     */
    protected function parseMarkdownFile(string $filePath, string $fallbackTitle): array
    {
        $rawMd = (string) @file_get_contents($filePath);
        $title = $fallbackTitle;

        if (preg_match('/^#\s+(.+)$/m', $rawMd, $m)) {
            $title = trim($m[1]);
            $rawMd = preg_replace('/^#\s+.+$/m', '', $rawMd, 1) ?? $rawMd;
        }

        $html = Str::markdown($rawMd, [
            'html_input' => 'allow',
            'allow_unsafe_links' => false,
        ]);

        $plainExcerpt = trim(preg_replace('/\s+/u', ' ', strip_tags($html)));

        return [
            'title'     => $title,
            'excerpt'   => Str::limit($plainExcerpt, 240),
            'content'   => $html,
            'thumbnail' => null,
        ];
    }
}
