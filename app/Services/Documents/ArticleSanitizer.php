<?php

namespace App\Services\Documents;

use InvalidArgumentException;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

final class ArticleSanitizer
{
    public function clean(string $html, bool $word = false): string
    {
        if (strlen($html) > DocumentValidator::MAX_TEXT_BYTES) {
            throw new InvalidArgumentException('Nội dung chuyển đổi vượt quá 2 MB.');
        }

        $config = (new HtmlSanitizerConfig)
            ->withMaxInputLength(DocumentValidator::MAX_TEXT_BYTES)
            ->allowLinkSchemes(['https', 'http', 'mailto'])
            ->allowMediaSchemes(['https', 'http'])
            ->allowElement('a', ['href', 'title'])
            ->allowElement('img', ['src', 'alt', 'title'])
            ->forceAttribute('img', 'loading', 'lazy')
            ->allowElement('td', ['colspan', 'rowspan'])
            ->allowElement('th', ['colspan', 'rowspan', 'scope']);

        foreach (explode(' ', 'p br hr div section article span b strong em i u s sub sup h1 h2 h3 h4 h5 h6 blockquote pre code ul ol li figure figcaption table caption thead tbody tfoot tr') as $tag) {
            $config = $config->allowElement($tag);
        }
        foreach (['script', 'style', 'head', 'title', 'iframe', 'svg', 'math', 'object', 'embed', 'form', 'template'] as $tag) {
            $config = $config->dropElement($tag);
        }

        if ($word) {
            $config = $config->allowElement('ol', ['start', 'type'])
                ->allowAttribute('style', ['p', 'span', 'div', 'td', 'th', 'h2', 'h3', 'h4', 'h5', 'h6'])
                ->withAttributeSanitizer(new WordStyleSanitizer);
        }

        return (new HtmlSanitizer($config))->sanitize($html);
    }
}
