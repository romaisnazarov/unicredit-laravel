<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum SearchType: string
{
    case DOCUMENT = 'document';

    case NEWS = 'news';

    case PAGE = 'page';
}
