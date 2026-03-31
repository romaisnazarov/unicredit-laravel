<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\ShortCodes;

use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Repositories\ShortCode\ShortCodeRepository;

class ShortCodeService
{
    use Cachable;

    private const string CACHE_KEY = 'short_codes';

    private array $shortCodeArray = [];

    /**
     * @uses getAllShortCodes()
     */
    public function __construct()
    {
        $this->shortCodeArray = $this->withCache(
            null,
            [self::CACHE_KEY],
            3600
        )->getAllShortCodes();
    }

    public function getAllShortCodes(): array
    {
        return app(ShortCodeRepository::class)->getAllAsArray();
    }

    public function replaceShortCodes(?string $text): ?string
    {
        return $text
            ? str_replace(array_keys($this->shortCodeArray), array_values($this->shortCodeArray), $text)
            : null;
    }
}
