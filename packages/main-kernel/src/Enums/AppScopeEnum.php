<?php

declare(strict_types=1);

namespace Tech\MainKernel\Enums;

enum AppScopeEnum: string
{
    case PUBLIC = 'public';
    case PRIVATE = 'private';
    case FULL = 'full';

    public function is(string $scope): bool
    {
        return $this === self::tryFrom($scope);
    }

    public function isNot(string $scope): bool
    {
        return !$this->is($scope);
    }
}
