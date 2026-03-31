<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Settings\Types;

use Tech\Page\Builder\Enums\SettingType;

final class StringSettingType extends AbstractSettingType
{
    public static function name(): string
    {
        return SettingType::STRING->name();
    }

    public static function type(): int
    {
        return SettingType::STRING->value;
    }
}
