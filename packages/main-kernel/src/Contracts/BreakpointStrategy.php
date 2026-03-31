<?php

declare(strict_types=1);

namespace Tech\MainKernel\Contracts;

interface BreakpointStrategy
{
    public function isMobileFirst(): bool;

    public function defaultBreakpoint(): string;

    /**
     * @todo replace to auto define order
     */
    public function breakpointsOrder(): array;
}
