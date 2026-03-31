<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Screens\Role;

use Exception;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Models\ExternalRole;
use Tech\Auth\Platform\Platform\Layouts\Role\ExternalRoleEditLayout;

//todo: check need and delete
final class ExternalRoleEditScreen extends Screen
{
    public ?ExternalRole $role = null;

    public function query(ExternalRole $role): iterable
    {
        return [
            'role' => $role,
        ];
    }


    public function name(): string
    {
        return 'Изменения внешней роли';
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
            Button::make(__('Save'))
                ->icon('bs.check-circle')
                ->method('save'),

            Button::make(__('Remove'))
                ->icon('bs.trash3')
                ->method('remove')
                ->canSee($this->role->exists),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return string[]|\Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        return [
            Layout::block([
                ExternalRoleEditLayout::class,
            ])
                ->title('Role'),
        ];
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function save(Request $request, ExternalRole $role)
    {
        $request->validate([
            'role.name' => 'required',
            'role.external_id' => [
                'required'
            ],
        ]);

        $role->fill($request->get('role'));

        $role->save();

        Toast::info(__('Role was saved'));

        return redirect()->route('platform.systems.external.roles');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws Exception
     */
    public function remove(ExternalRole $role)
    {
        $role->delete();

        Toast::info(__('Role was removed'));

        return redirect()->route('platform.systems.roles');
    }
}
