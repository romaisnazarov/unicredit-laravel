<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Enums\Menu;

enum FooterPosition: int
{
    case LEFT = 1;

    case MIDDLE = 2;
    case RIGHT = 3;

    case BOTTOM = 4;

    case INFORMATION = 5;
}
