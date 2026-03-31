<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\User;

use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;
use Tech\Auth\Platform\Models\User;

final class UserEditLayout extends Rows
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
            Input::make('user.name')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Name'))
                ->placeholder(__('Name'))
                ->readonly($isExternalUser),

            Input::make('user.email')
                ->type('email')
                ->required()
                ->title(__('Email'))
                ->placeholder(__('Email'))
                ->readonly($isExternalUser),
        ];
    }
}
