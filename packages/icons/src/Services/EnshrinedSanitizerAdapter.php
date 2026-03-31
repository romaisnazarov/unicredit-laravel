<?php

declare(strict_types=1);

namespace Tech\Icons\Services;

use Cat4year\SvgReuser\Sanitizer\Sanitizer;
use enshrined\svgSanitize\Sanitizer as EnshrinedSanitizer;

final readonly class EnshrinedSanitizerAdapter implements Sanitizer
{
    private EnshrinedSanitizer $sanitizer;

    public function __construct(bool $needMinify = true)
    {
        $this->sanitizer = new EnshrinedSanitizer();
        $this->sanitizer->minify($needMinify);
    }

    public function sanitize(string $xml): string
    {
        return (string) $this->sanitizer->sanitize($xml);
    }
}
