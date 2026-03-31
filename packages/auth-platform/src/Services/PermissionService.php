<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services;

use Illuminate\Http\Request;
use Orchid\Support\Facades\Alert;
use Tech\Auth\Platform\Enums\PermissionType;

class PermissionService
{
    public function __construct()
    {
    }

    public function saveContentPermissionCheck($item, Request $request, ?string $permissionType = 'content'): void
    {
        $permissionTypes = $this->permissionSaveType($permissionType);

        $permission = !$item->exists ? $permissionTypes[0] : $permissionTypes[1];

        if (!$request->user()->hasAccess($permission)) {
            Alert::error('У вас нет прав для выполнения этого действия');
        }
    }

    public function permissionSaveType($type): array
    {
        return match ($type) {
            'content' => [PermissionType::CONTENT_CREATE->value, PermissionType::CONTENT_UPDATE->value],
            'warning' => [PermissionType::WARNING_CREATE->value, PermissionType::WARNING_UPDATE->value],
            'atm' => [PermissionType::ATM_CREATE->value, PermissionType::ATM_UPDATE->value],
        };
    }
}
