<?php

declare(strict_types=1);

namespace Tech\Icons\Observers;

use Tech\Icons\Models\Icon;
use Tech\Icons\Services\IconService;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

final readonly class IconObserver implements ShouldHandleEventsAfterCommit
{
    public function __construct(private IconService $iconService)
    {
    }

    public function created(Icon $icon): void
    {
        $this->iconService->buildSprite();
    }

    public function updated(Icon $icon): void
    {
        $this->iconService->buildSprite();
    }

    public function deleted(Icon $icon): void
    {
        $this->iconService->buildSprite();
    }

    public function restored(Icon $icon): void
    {
        $this->iconService->buildSprite();
    }

    public function forceDeleted(Icon $icon): void
    {
        $this->iconService->buildSprite();
    }
}
