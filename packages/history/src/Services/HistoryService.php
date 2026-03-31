<?php

declare(strict_types=1);

namespace Tech\History\Services;

use Tech\History\Repositories\HistoryRepository;

final class HistoryService
{
    public function __construct(private HistoryRepository $repository)
    {
    }
}
