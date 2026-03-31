<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Enums;

enum SeoContentType: string
{
    case WEBSITE = 'website';
    case ARTICLE = 'article';
    case PRODUCT = 'product';
    case VIDEO = 'video';
    case PROFILE = 'profile';
    case BOOK = 'book';

    public static function default(): self
    {
        return self::WEBSITE;
    }

    public function name(): string
    {
        return $this->value;
    }
}
