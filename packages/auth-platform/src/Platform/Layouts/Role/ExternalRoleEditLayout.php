<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\Role;

use Orchid\Platform\Models\Role;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Auth\Platform\Enums\ExternalRoleSource;

//todo: check need and delete
final class ExternalRoleEditLayout extends Rows
{
    public function fields(): array
    {
        return [
            Input::make('role.name')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Name'))
                ->placeholder(__('Name'))
                ->help(__('Имя связи маппинга')),

            Input::make('role.external_id')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('DN'))
                ->placeholder(__('DN'))
                ->help(__('DN группы LDAP')),

            Select::make('role.role_id')
                ->required()
                ->title(__('Роль CMS'))
                ->fromModel(Role::class, 'name'),

            Select::make('role.source')
                ->required()
                ->title('Источник')
                ->fromEnum(ExternalRoleSource::class, 'name')
        ];
    }
}
