<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\Role;

use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

final class RoleEditLayout extends Rows
{
    /**
     * The screen's layout elements.
     *
     * @return Field[]
     */
    public function fields(): array
    {
        return [
            Input::make('role.name')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Name'))
                ->placeholder(__('Name'))
                ->help(__('Role display name')),

            Input::make('role.slug')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Slug'))
                ->placeholder(__('Slug'))
                ->help(__('Actual name in the system')),

            Input::make('role.keycloak_role_name')
                ->type('text')
                ->max(255)
                ->title('Keycloak role name')
                ->placeholder('Роль из Access Token')
                ->help('Название роли из Keycloak, которая маппится на эту роль CMS'),

            Input::make('role.ldap_group_cn')
                ->type('text')
                ->max(255)
                ->title('LDAP group CN')
                ->placeholder('CN группы из LDAP')
                ->help('CN группы LDAP (например, Admins), которая маппится на эту роль CMS'),
        ];
    }
}
