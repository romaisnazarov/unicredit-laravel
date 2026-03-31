<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Tech\MainKernel\Contracts\BreakpointStrategy;
use Tech\MainKernel\Enums\BreakpointEnum;

final readonly class AppBreakpointStrategy implements BreakpointStrategy
{
    public function isMobileFirst(): bool
    {
        return false;
    }

    public function defaultBreakpoint(): string
    {
        return BreakpointEnum::default()->name;
    }

    public function breakpointsOrder(): array
    {
        return [
            BreakpointEnum::XS->name,
            BreakpointEnum::LG->name,
            BreakpointEnum::XXL->name,
        ];
    }
}
