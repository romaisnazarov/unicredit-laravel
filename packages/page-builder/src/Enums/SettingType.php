<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Enums;

use Tech\Page\Builder\Services\Settings\Types\AttachmentSettingType;
use Tech\Page\Builder\Services\Settings\Types\StringSettingType;

enum SettingType: int
{
    case STRING = 1;
    case ATTACHMENT = 2;

    public function class(): string
    {
        return match ($this) {
            self::STRING => StringSettingType::class,
            self::ATTACHMENT => AttachmentSettingType::class,
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::STRING => 'string',
            self::ATTACHMENT => 'attachment',
        };
    }
}
