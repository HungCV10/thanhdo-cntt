<?php

namespace App\Services\Documents;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

final class WordStyleSanitizer implements AttributeSanitizerInterface
{
    public function getSupportedElements(): ?array
    {
        return null;
    }

    public function getSupportedAttributes(): ?array
    {
        return ['style'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        $safe = [];
        foreach (explode(';', $value) as $declaration) {
            $declaration = strtolower(trim($declaration));
            if (preg_match('/^(?:(?:background-)?color:#[0-9a-f]{6}|text-align:(?:left|center|right|justify)|font-size:(?:1[6-9]|2[0-9]|3[0-6])pt)$/D', $declaration)) {
                $safe[] = $declaration;
            }
        }

        return $safe ? implode(';', $safe) : null;
    }
}
