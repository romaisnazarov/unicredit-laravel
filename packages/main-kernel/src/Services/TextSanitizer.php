<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

final readonly class TextSanitizer
{
    public static function clean(string $text): string
    {
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\x{00A0}|\s+/u', ' ', $text);

        return mb_trim($text);
    }
}
