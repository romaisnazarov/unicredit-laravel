<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Enums;

//todo: technical pages are in section. Need refactor
enum TechnicalPage: string
{
    case NOT_FOUND = '9e65d288-51ca-4e0e-ae19-0e02a8503944';

    case INTERNAL_ERROR = '01960fab-9ab7-7293-9d09-f7b7d21efade';

    case SEARCH = '019927ee-6995-7279-a985-988f97ac100a';
    case PAGES_TEMPLATE = '019a2f71-cf05-7366-87ad-41d6c7aa86c3';

    public static function allIds(): array
    {
        return array_column(self::cases(), 'value');
    }
}
