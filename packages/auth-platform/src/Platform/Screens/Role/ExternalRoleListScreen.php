<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Screens\Role;

use Orchid\Screen\Action;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Tech\Auth\Platform\Models\ExternalRole;
use Tech\Auth\Platform\Platform\Layouts\Role\ExternalRoleListLayout;

//todo: check need and delete
final class ExternalRoleListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'roles' => ExternalRole::with('role')->filters()->defaultSort('id', 'desc')->paginate(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Роли из внешних систем';
    }


    public function permission(): ?iterable
    {
        return [
            'platform.systems.external.roles',
        ];
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->href(route('platform.systems.external.roles.create')),
        ];
    }

    public function layout(): iterable
    {
        return [
            ExternalRoleListLayout::class,
        ];
    }
}
