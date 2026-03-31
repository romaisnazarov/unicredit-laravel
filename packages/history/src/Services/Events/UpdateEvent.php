<?php

declare(strict_types=1);

namespace Tech\History\Services\Events;

use Tech\History\Enums\EventType;
use Tech\History\Repositories\Contracts\FireHistoryContract;

final class UpdateEvent extends Event
{
    public function __construct(FireHistoryContract $contractRepository, ?string $modelId, int $userId)
    {
        $locale = app()->getLocale();
        $type = EventType::UPDATE;

        parent::__construct($locale, $type, $contractRepository, $modelId, $userId);
    }
}
