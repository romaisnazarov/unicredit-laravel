<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\User;

use Orchid\Platform\Models\Role;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Auth\Platform\Models\User;

final class UserRoleLayout extends Rows
{
    /**
     * The screen's layout elements.
     *
     * @return Field[]
     */
    public function fields(): array
    {
        /** @var User|null $user */
        $user = $this->query->get('user');
        $isExternalUser = $user && $user->isExternalUser();

        return [
            Select::make('user.roles.')
                ->fromModel(Role::class, 'name')
                ->multiple()
                ->title(__('Name role'))
                ->help($isExternalUser
                    ? __('Роли синхронизируются из внешней системы')
                    : __('Укажите, к каким группам должна принадлежать эта учетная запись'))
                ->disabled($isExternalUser),
        ];
    }
}
