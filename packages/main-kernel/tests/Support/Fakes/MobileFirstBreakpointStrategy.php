<?php

declare(strict_types=1);

namespace Tech\Main\Kernel\Tests\Support\Fakes;

use Tech\MainKernel\Contracts\BreakpointStrategy;
use Tech\MainKernel\Enums\BreakpointEnum;

final readonly class MobileFirstBreakpointStrategy implements BreakpointStrategy
{
    public function isMobileFirst(): bool
    {
        return true;
    }

    public function defaultBreakpoint(): string
    {
        return BreakpointEnum::XS->name;
    }

    public function breakpointsOrder(): array
    {
        return [
            BreakpointEnum::XXL->name,
            BreakpointEnum::LG->name,
            BreakpointEnum::XS->name,
        ];
    }
}
