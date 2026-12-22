<?php

namespace App\Services\Documents;

use Closure;
use DOMDocument;
use DOMElement;
use DOMXPath;
use InvalidArgumentException;
use ZipArchive;

final class DocxParser
{
    private DOMXPath $xpath;

    private array $styles = [];

    private array $numbering = [];

    private array $counters = [];

    private array $relationships = [];

    private array $images = [];

    private array $warnings = [];

    private ?string $firstImage = null;

    private ?string $thumbnail = null;

    public function __construct(
        private readonly DocumentValidator $validator,
        private readonly ZipArchive $zip,
        private readonly Closure $saveImage,
    ) {}

    public function parse(string $fallbackTitle): array
    {
        $document = $this->validator->readXml($this->zip, 'word/document.xml');
        $this->xpath = $this->wordXPath($document);
        $body = $this->xpath->query('/w:document/w:body')->item(0);
        if (! $body instanceof DOMElement) {
            throw new InvalidArgumentException('Không tìm thấy nội dung chính của Word.');
        }
        $this->readStyles();
        $this->readNumbering();
        $this->readRelationships();

        if ($this->xpath->query('//*[local-name()="oMath" or local-name()="txbxContent" or local-name()="altChunk"]')->length) {
            $this->warnings[] = 'Có công thức, hộp văn bản hoặc nội dung nhúng cần kiểm tra thủ công.';
        }
        [$title, $titleNode] = $this->findTitle($body, $fallbackTitle);
        $content = $this->renderBlocks($body, $titleNode);

        return [
            'title' => $title,
            'content' => $content,
            'thumbnail' => $this->thumbnail ?? $this->firstImage,
            'warnings' => array_values(array_unique($this->warnings)),
        ];
    }

    private function wordXPath(DOMDocument $document): DOMXPath
    {
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xpath->registerNamespace('wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing');

        return $xpath;
    }

    private function optionalXml(string $name): ?DOMXPath
    {
        return $this->zip->locateName($name) === false
            ? null
            : $this->wordXPath($this->validator->readXml($this->zip, $name));
    }

    private function readStyles(): void
    {
        $styles = $this->optionalXml('word/styles.xml');
        if (! $styles) {
            return;
        }
        foreach ($styles->query('/w:styles/w:style') as $style) {
            $id = $styles->evaluate('string(@w:styleId)', $style);
            $this->styles[$id] = [
                'name' => $styles->evaluate('string(w:name/@w:val)', $style),
                'parent' => $styles->evaluate('string(w:basedOn/@w:val)', $style),
                'outline' => $styles->evaluate('string(w:pPr/w:outlineLvl/@w:val)', $style),
                'numId' => $styles->evaluate('string(w:pPr/w:numPr/w:numId/@w:val)', $style),
                'level' => $styles->evaluate('string(w:pPr/w:numPr/w:ilvl/@w:val)', $style),
            ];
        }
    }

    private function readNumbering(): void
    {
        $numbering = $this->optionalXml('word/numbering.xml');
        if (! $numbering) {
            return;
        }
        $abstract = [];
        foreach ($numbering->query('/w:numbering/w:abstractNum') as $definition) {
            $id = $numbering->evaluate('string(@w:abstractNumId)', $definition);
            foreach ($numbering->query('w:lvl', $definition) as $level) {
                $index = (int) $numbering->evaluate('string(@w:ilvl)', $level);
                $abstract[$id][$index] = $this->listDefinition($numbering, $level);
            }
        }
        foreach ($numbering->query('/w:numbering/w:num') as $num) {
            $id = $numbering->evaluate('string(@w:numId)', $num);
            $abstractId = $numbering->evaluate('string(w:abstractNumId/@w:val)', $num);
            $this->numbering[$id] = $abstract[$abstractId] ?? [];
            foreach ($numbering->query('w:lvlOverride', $num) as $override) {
                $level = (int) $numbering->evaluate('string(@w:ilvl)', $override);
                $definition = $numbering->query('w:lvl', $override)->item(0);
                if ($definition instanceof DOMElement) {
                    $this->numbering[$id][$level] = $this->listDefinition($numbering, $definition);
                }
                $start = $numbering->evaluate('string(w:startOverride/@w:val)', $override);
                if ($start !== '' && isset($this->numbering[$id][$level])) {
                    $this->numbering[$id][$level]['start'] = $this->boundedNumber($start);
                }
            }
        }
    }

    private function listDefinition(DOMXPath $xpath, DOMElement $level): array
    {
        return [
            'format' => $xpath->evaluate('string(w:numFmt/@w:val)', $level),
            'start' => $this->boundedNumber($xpath->evaluate('string(w:start/@w:val)', $level) ?: '1'),
        ];
    }

    private function boundedNumber(string $value): int
    {
        return max(0, min(999999, (int) $value));
    }

    private function readRelationships(): void
    {
        $rels = $this->optionalXml('word/_rels/document.xml.rels');
        if (! $rels) {
            return;
        }
        foreach ($rels->query('//*[local-name()="Relationship"]') as $rel) {
            $this->relationships[$rel->getAttribute('Id')] = [
                'type' => $rel->getAttribute('Type'),
                'target' => $rel->getAttribute('Target'),
                'external' => $rel->getAttribute('TargetMode') === 'External',
            ];
        }
    }

    private function value(DOMElement $node, string $path): string
    {
        return $this->xpath->evaluate('string('.$path.')', $node);
    }

    private function styleChain(DOMElement $paragraph): array
    {
        $id = $this->value($paragraph, 'w:pPr/w:pStyle/@w:val');
        $chain = [];
        while ($id !== '' && ! isset($chain[$id]) && count($chain) < 16) {
            $chain[$id] = $this->styles[$id] ?? [];
            $id = $chain[$id]['parent'] ?? '';
        }

        return $chain;
    }

    private function paragraphStyle(DOMElement $paragraph): string
    {
        foreach ($this->styleChain($paragraph) as $id => $style) {
            foreach ([$id, $style['name'] ?? ''] as $name) {
                $name = strtolower(preg_replace('/[\s_-]+/', '', $name));
                if (in_array($name, ['title', 'caption', 'quote', 'intensequote'], true)) {
                    return $name;
                }
                if (preg_match('/^heading([1-9])$/D', $name, $match)) {
                    return 'h'.min(6, (int) $match[1] + 1);
                }
            }
            if (($style['outline'] ?? '') !== '' && (int) $style['outline'] < 9) {
                return 'h'.max(2, min(6, (int) $style['outline'] + 2));
            }
        }
        $outline = $this->value($paragraph, 'w:pPr/w:outlineLvl/@w:val');

        return $outline !== '' && (int) $outline < 9 ? 'h'.max(2, min(6, (int) $outline + 2)) : 'p';
    }

    private function paragraphText(DOMElement $paragraph): string
    {
        $text = '';
        foreach ($this->xpath->query('.//w:t[not(ancestor::w:txbxContent) and not(ancestor::w:del)] | .//w:tab | .//w:br', $paragraph) as $part) {
            $text .= $part->localName === 't' ? $part->textContent : ' ';
        }

        return trim(preg_replace('/[\s\p{Z}]+/u', ' ', $text));
    }

    private function findTitle(DOMElement $body, string $fallback): array
    {
        $candidates = [];
        foreach ($this->xpath->query('w:p', $body) as $paragraph) {
            $text = $this->paragraphText($paragraph);
            if ($text === '') {
                continue;
            }
            if (count($candidates) >= 6) {
                break;
            }
            $style = $this->paragraphStyle($paragraph);
            $list = $this->listInfo($paragraph);
            $media = $this->xpath->query('.//w:drawing | .//w:pict | .//w:object', $paragraph)->length > 0;
            $candidates[] = compact('paragraph', 'text', 'style', 'list', 'media');
        }
        foreach ($candidates as $candidate) {
            if ($candidate['style'] === 'title' && mb_strlen($candidate['text']) <= 255 && ! $candidate['list']) {
                return [$candidate['text'], $candidate['media'] ? null : $candidate['paragraph']];
            }
        }

        $first = null;
        foreach ($candidates as $candidate) {
            if (preg_match('/^(trường đại học|khoa công nghệ thông tin|hà nội,\s*ngày)/iu', $candidate['text'])) {
                continue;
            }
            $first = $candidate;
            if ($candidate['style'] === 'h2' && mb_strlen($candidate['text']) <= 255 && ! $candidate['list']) {
                return [$candidate['text'], $candidate['media'] ? null : $candidate['paragraph']];
            }
            break;
        }
        if ($first && $this->xpath->query('following-sibling::w:p[.//w:t or .//w:drawing] | following-sibling::w:tbl', $first['paragraph'])->length
            && $first['style'] === 'p' && ! $first['list'] && ! $first['media']
            && mb_strlen($first['text']) <= 120 && ! preg_match('/[.!?;:]$/u', $first['text'])
            && ! preg_match('/^(trường đại học|khoa công nghệ thông tin|hình\s+\d|ảnh\s+\d|bảng\s+\d)/iu', $first['text'])) {
            return [$first['text'], $first['paragraph']];
        }

        $this->warnings[] = 'Không nhận diện được tiêu đề rõ ràng, sử dụng tên tệp.';

        return [$fallback, null];
    }

    private function listInfo(DOMElement $paragraph): ?array
    {
        $id = $this->value($paragraph, 'w:pPr/w:numPr/w:numId/@w:val');
        $level = $this->value($paragraph, 'w:pPr/w:numPr/w:ilvl/@w:val');
        foreach ($this->styleChain($paragraph) as $style) {
            if ($id === '') {
                $id = $style['numId'] ?? '';
            }
            if ($level === '') {
                $level = $style['level'] ?? '';
            }
        }
        if ($id === '' || $id === '0') {
            return null;
        }
        $level = max(0, min(8, (int) $level));
        $definition = $this->numbering[$id][$level] ?? ['format' => 'bullet', 'start' => 1];

        return ['id' => $id, 'level' => $level, ...$definition];
    }

    private function renderBlocks(DOMElement $container, ?DOMElement $titleNode = null): string
    {
        $blocks = [];
        $items = [];
        foreach ($container->childNodes as $node) {
            if (! $node instanceof DOMElement || ($titleNode && $node->isSameNode($titleNode))) {
                continue;
            }
            if ($node->localName === 'p' && $node->namespaceURI === $container->namespaceURI) {
                $paragraph = $this->renderParagraph($node);
                if ($paragraph['html'] === '') {
                    continue;
                }
                if ($list = $this->listInfo($node)) {
                    if (! isset($this->numbering[$list['id']][$list['level']])) {
                        $this->warnings[] = 'Có danh sách thiếu định nghĩa đánh số, sử dụng dấu đầu dòng.';
                    } elseif (! in_array($list['format'], ['bullet', 'decimal', 'lowerLetter', 'upperLetter', 'lowerRoman', 'upperRoman'], true)) {
                        $this->warnings[] = 'Có kiểu đánh số Word đặc biệt đã được đơn giản hóa.';
                    }
                    for ($level = $list['level'] + 1; $level <= 8; $level++) {
                        unset($this->counters[$list['id']][$level]);
                    }
                    $number = $this->counters[$list['id']][$list['level']] ?? $list['start'];
                    $this->counters[$list['id']][$list['level']] = $number + 1;
                    $items[] = [...$list, 'number' => $number, 'html' => $paragraph['html']];

                    continue;
                }
                $this->flushList($blocks, $items);
                $last = array_key_last($blocks);
                if ($paragraph['caption'] && $last !== null && str_ends_with($blocks[$last], '</figure>')) {
                    $blocks[$last] = substr($blocks[$last], 0, -9).'<figcaption>'.$paragraph['inline'].'</figcaption></figure>';
                } else {
                    $blocks[] = $paragraph['html'];
                }
            } elseif ($node->nodeName === 'w:tbl') {
                $this->flushList($blocks, $items);
                $blocks[] = $this->renderTable($node);
            } elseif (in_array($node->nodeName, ['w:sdt', 'w:customXml', 'w:ins'], true)) {
                $this->flushList($blocks, $items);
                $content = $node->nodeName === 'w:sdt' ? $this->xpath->query('w:sdtContent', $node)->item(0) : $node;
                if ($content instanceof DOMElement) {
                    $blocks[] = $this->renderBlocks($content);
                }
            } elseif (! in_array($node->nodeName, ['w:tcPr', 'w:sectPr', 'w:bookmarkStart', 'w:bookmarkEnd', 'w:proofErr', 'w:del'], true)) {
                $this->warnings[] = 'Có thành phần Word chưa được chuyển đổi đầy đủ.';
            }
        }
        $this->flushList($blocks, $items);

        return implode("\n", $blocks);
    }

    private function flushList(array &$blocks, array &$items): void
    {
        $position = 0;
        while (isset($items[$position])) {
            $blocks[] = $this->renderList($items, $position, $items[$position]['level']);
        }
        $items = [];
    }

    private function renderList(array $items, int &$position, int $level): string
    {
        $first = $items[$position];
        $format = $first['format'];
        $ordered = ! in_array($format, ['bullet', 'none', ''], true);
        $tag = $ordered ? 'ol' : 'ul';
        $type = ['lowerLetter' => 'a', 'upperLetter' => 'A', 'lowerRoman' => 'i', 'upperRoman' => 'I'][$format] ?? null;
        $attributes = $ordered ? ' start="'.min(999999, $first['number']).'"'.($type ? ' type="'.$type.'"' : '') : '';
        $html = '<'.$tag.$attributes.'>';
        while (isset($items[$position])) {
            $item = $items[$position];
            if ($item['level'] !== $level || $item['id'] !== $first['id'] || $item['format'] !== $format) {
                break;
            }
            $position++;
            $html .= '<li>'.$item['html'];
            while (isset($items[$position]) && $items[$position]['level'] > $level) {
                $html .= $this->renderList($items, $position, $items[$position]['level']);
            }
            $html .= '</li>';
        }

        return $html.'</'.$tag.'>';
    }

    private function renderParagraph(DOMElement $node): array
    {
        $inline = $this->renderInline($node);
        $text = $this->paragraphText($node);
        $style = $this->paragraphStyle($node);
        $caption = $style === 'caption' || preg_match('/^(?:hình|ảnh|figure|photo)\s*\d+\s*[:.\-–]/iu', $text);
        if ($inline === '') {
            return ['html' => '', 'inline' => '', 'caption' => false];
        }
        if ($text === '' && str_contains($inline, '<img')) {
            return ['html' => '<figure>'.$inline.'</figure>', 'inline' => $inline, 'caption' => false];
        }
        $tag = match ($style) {
            'title' => 'h2',
            'quote', 'intensequote' => 'blockquote',
            'caption' => 'p',
            default => $style,
        };
        $align = $this->value($node, 'w:pPr/w:jc/@w:val');
        $fill = $this->value($node, 'w:pPr/w:shd/@w:fill');
        $styles = [];
        if (in_array($align, ['left', 'right', 'center', 'both', 'justify'], true)) {
            $styles[] = 'text-align:'.($align === 'both' ? 'justify' : $align);
        }
        if (preg_match('/^[a-f0-9]{6}$/iD', $fill)) {
            $styles[] = 'background-color:#'.$fill;
        }
        $attributes = $styles ? ' style="'.implode(';', $styles).'"' : '';

        return ['html' => "<{$tag}{$attributes}>{$inline}</{$tag}>", 'inline' => $inline, 'caption' => (bool) $caption];
    }

    private function renderInline(DOMElement $parent): string
    {
        $html = '';
        foreach ($parent->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }
            if ($child->nodeName === 'w:r') {
                $html .= $this->renderRun($child);
            } elseif ($child->nodeName === 'w:hyperlink') {
                $label = $this->renderInline($child);
                $relationship = $this->relationships[$this->value($child, '@r:id')] ?? [];
                $url = $relationship['target'] ?? '';
                $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
                $html .= str_ends_with($relationship['type'] ?? '', '/hyperlink') && in_array($scheme, ['https', 'http', 'mailto'], true)
                    ? '<a href="'.e($url).'">'.$label.'</a>'
                    : $label;
            } elseif (in_array($child->nodeName, ['w:ins', 'w:smartTag', 'w:customXml', 'w:sdt', 'w:sdtContent', 'w:fldSimple'], true)) {
                $html .= $this->renderInline($child);
            }
        }

        return $html;
    }

    private function renderRun(DOMElement $run): string
    {
        $html = '';
        foreach ($run->childNodes as $child) {
            switch ($child->nodeName) {
                case 'w:t':
                    $html .= $this->formatText(e($child->textContent), $run);
                    break;
                case 'w:br':
                case 'w:cr':
                    $html .= '<br>';
                    break;
                case 'w:tab':
                    $html .= '&emsp;';
                    break;
                case 'w:drawing':
                    $html .= $this->renderDrawing($child);
                    break;
                case 'w:object':
                case 'w:pict':
                case 'w:footnoteReference':
                case 'w:endnoteReference':
                    $this->warnings[] = 'Có đối tượng, ảnh kiểu cũ hoặc chú thích cuối trang chưa được hỗ trợ.';
                    break;
            }
        }

        return $html;
    }

    private function formatText(string $text, DOMElement $run): string
    {
        foreach (['b' => 'strong', 'i' => 'em', 'u' => 'u', 'strike' => 's'] as $property => $tag) {
            if ($this->xpath->query('w:rPr/w:'.$property.'[not(@w:val="0") and not(@w:val="false") and not(@w:val="none") and not(@w:val="off")]', $run)->length) {
                $text = "<{$tag}>{$text}</{$tag}>";
            }
        }
        $vertical = $this->value($run, 'w:rPr/w:vertAlign/@w:val');
        if (in_array($vertical, ['superscript', 'subscript'], true)) {
            $tag = $vertical === 'superscript' ? 'sup' : 'sub';
            $text = "<{$tag}>{$text}</{$tag}>";
        }
        $color = $this->value($run, 'w:rPr/w:color/@w:val');
        $size = (int) $this->value($run, 'w:rPr/w:sz/@w:val') / 2;
        $styles = [];
        if (preg_match('/^[a-f0-9]{6}$/iD', $color)) {
            $styles[] = 'color:#'.$color;
        }
        if ($size >= 16 && $size <= 36) {
            $styles[] = 'font-size:'.round($size).'pt';
        }

        return $styles ? '<span style="'.implode(';', $styles).'">'.$text.'</span>' : $text;
    }

    private function renderDrawing(DOMElement $drawing): string
    {
        $alt = $this->value($drawing, './/wp:docPr/@descr') ?: $this->value($drawing, './/wp:docPr/@title');
        $html = '';
        foreach ($this->xpath->query('.//a:blip', $drawing) as $blip) {
            $id = $this->value($blip, '@r:embed');
            $relationship = $this->relationships[$id] ?? [];
            $target = $relationship['target'] ?? '';
            if (! str_ends_with($relationship['type'] ?? '', '/image') || ($relationship['external'] ?? true)
                || ! preg_match('~^media/[^/\\\\]+\.(png|jpe?g|webp)$~iD', $target)) {
                throw new InvalidArgumentException('DOCX chứa ảnh ngoài hoặc định dạng ảnh chưa hỗ trợ.');
            }
            if (! isset($this->images[$target])) {
                $bytes = $this->zip->getFromName('word/'.$target, 10 * 1024 * 1024 + 1);
                if (! $bytes || strlen($bytes) > 10 * 1024 * 1024) {
                    throw new InvalidArgumentException('Không đọc được ảnh hoặc ảnh vượt quá 10 MB.');
                }
                $path = ($this->saveImage)($bytes, strtolower(pathinfo($target, PATHINFO_EXTENSION)));
                $this->images[$target] = $path;
                $this->firstImage ??= $path;
                $size = getimagesizefromstring($bytes);
                if ($size[0] >= 300 && $size[1] >= 160) {
                    $this->thumbnail ??= $path;
                }
            }
            $html .= '<img src="'.e(asset('storage/'.$this->images[$target])).'" alt="'.e($alt ?: 'Hình ảnh bài viết').'" loading="lazy">';
        }
        if ($html === '') {
            $this->warnings[] = 'Có hình vẽ hoặc biểu đồ Word chưa được chuyển đổi.';
        }

        return $html;
    }

    private function renderTable(DOMElement $table): string
    {
        $rows = [];
        $active = [];
        foreach ($this->xpath->query('w:tr', $table) as $row) {
            $rowIndex = count($rows);
            $rows[$rowIndex] = [];
            $nextActive = [];
            $column = max(0, min(100, (int) $this->value($row, 'w:trPr/w:gridBefore/@w:val')));
            if ($column) {
                $rows[$rowIndex][] = ['html' => '', 'colspan' => $column, 'rowspan' => 1, 'tag' => 'td', 'style' => ''];
            }
            $header = $this->xpath->query('w:trPr/w:tblHeader[not(@w:val="0") and not(@w:val="false") and not(@w:val="off")]', $row)->length > 0;
            foreach ($this->xpath->query('w:tc', $row) as $cell) {
                $span = max(1, min(100, (int) $this->value($cell, 'w:tcPr/w:gridSpan/@w:val')));
                $merge = $this->xpath->query('w:tcPr/w:vMerge', $cell)->item(0);
                $continuation = $merge && $this->value($cell, 'w:tcPr/w:vMerge/@w:val') !== 'restart';
                $content = $this->renderBlocks($cell);
                if ($continuation && isset($active[$column]) && $active[$column]['span'] === $span) {
                    $previous = $active[$column];
                    $rows[$previous['row']][$previous['cell']]['rowspan']++;
                    if ($content !== '') {
                        $rows[$previous['row']][$previous['cell']]['html'] .= $content;
                    }
                    $nextActive[$column] = $previous;
                } else {
                    $index = count($rows[$rowIndex]);
                    $fill = $this->value($cell, 'w:tcPr/w:shd/@w:fill');
                    $rows[$rowIndex][] = [
                        'html' => $content, 'colspan' => $span, 'rowspan' => 1,
                        'tag' => $header ? 'th' : 'td',
                        'style' => preg_match('/^[a-f0-9]{6}$/iD', $fill) ? ' style="background-color:#'.$fill.'"' : '',
                    ];
                    if ($merge) {
                        $nextActive[$column] = ['row' => $rowIndex, 'cell' => $index, 'span' => $span];
                    }
                }
                $column += $span;
            }
            $active = $nextActive;
        }

        $html = '<div><table><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $tag = $cell['tag'];
                $attrs = ($cell['colspan'] > 1 ? ' colspan="'.$cell['colspan'].'"' : '')
                    .($cell['rowspan'] > 1 ? ' rowspan="'.$cell['rowspan'].'"' : '')
                    .$cell['style'];
                $html .= "<{$tag}{$attrs}>{$cell['html']}</{$tag}>";
            }
            $html .= '</tr>';
        }

        return $html.'</tbody></table></div>';
    }
}
