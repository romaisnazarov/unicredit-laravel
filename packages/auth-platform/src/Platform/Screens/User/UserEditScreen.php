<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Screens\User;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Orchid\Access\Impersonation;
use Orchid\Platform\Models\Role;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Events\UserRoleAddEvent;
use Tech\Auth\Platform\Events\UserRoleDeletedEvent;
use Tech\Auth\Platform\Models\User;
use Tech\Auth\Platform\Platform\Layouts\User\UserEditLayout;
use Tech\Auth\Platform\Platform\Layouts\User\UserPasswordLayout;
use Tech\Auth\Platform\Platform\Layouts\User\UserRoleLayout;

use function request;

final class UserEditScreen extends Screen
{
    /** @var User */
    public $user;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(User $user): iterable
    {
        $user->load(['roles']);

        return [
            'user'       => $user,
            'permission' => $user->getStatusPermission(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->user->exists ? 'Edit User' : 'Create User';
    }

    /**
     * Display header description.
     */
    public function description(): ?string
    {
        return 'User profile and privileges, including their associated role.';
    }

    public function permission(): ?iterable
    {
        return [
            'platform.systems.users',
        ];
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        $isExternalUser = $this->user->exists && $this->user->isExternalUser();

        return [
            Button::make(__('Impersonate user'))
                ->icon('bg.box-arrow-in-right')
                ->confirm(__('You can revert to your original state by logging out.'))
                ->method('loginAs')
                ->canSee($this->user->exists && $this->user->id !== request()->user()->id),

            Button::make(__('Remove'))
                ->icon('bs.trash3')
                ->confirm(__('Once the account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.'))
                ->method('remove')
                ->canSee($this->user->exists),

            Button::make(__('Save'))
                ->icon('bs.check-circle')
                ->method('save')
                ->canSee(!$isExternalUser),
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        $isExternalUser = $this->user->exists && $this->user->isExternalUser();

        if ($isExternalUser) {
            return [
                Layout::block(UserEditLayout::class)
                    ->title(__('Profile Information'))
                    ->description(__('This user is managed by an external system (LDAP/Keycloak). Only deletion is allowed.')),

                Layout::block(UserRoleLayout::class)
                    ->title(__('Roles'))
                    ->description(__('Roles are synchronized from the external system.')),
            ];
        }

        return [
            Layout::block(UserEditLayout::class)
                ->title(__('Profile Information'))
                ->description(__('Update your account\'s profile information and email address.'))
                ->commands(
                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->canSee($this->user->exists)
                        ->method('save')
                ),

            Layout::block(UserPasswordLayout::class)
                ->title(__('Password'))
                ->description(__('Ensure your account is using a long, random password to stay secure.'))
                ->commands(
                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->canSee($this->user->exists)
                        ->method('save')
                ),

            Layout::block(UserRoleLayout::class)
                ->title(__('Roles'))
                ->description(__('A Role defines a set of tasks a user assigned the role is allowed to perform.'))
                ->commands(
                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->canSee($this->user->exists)
                        ->method('save')
                ),
        ];
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function save(User $user, Request $request)
    {
        if ($user->isExternalUser()) {
            Toast::error(__('External users cannot be edited. Only deletion is allowed.'));
            return redirect()->back();
        }

        $request->validate([
            'user.email' => [
                'required',
                Rule::unique(User::class, 'email')->ignore($user),
            ],
        ]);

        $permissions = collect($request->get('permissions'))
            ->map(static fn ($value, $key) => [base64_decode($key) => $value])
            ->collapse()
            ->toArray();

        $user->when($request->filled('user.password'), static function (Builder $builder) use ($request): void {
            $builder->getModel()->password = Hash::make($request->input('user.password'));
        });

        $user
            ->fill($request->collect('user')->except(['password', 'permissions', 'roles'])->toArray())
            ->forceFill(['permissions' => $permissions])
            ->save();

        $roles = $request->input('user.roles');
        $removedRoles = $user->getRemovedRoles($roles ?? []);
        $addedRoles = $user->getAddedRoles($roles ?? []);

        if (!empty($removedRoles)) {
            $adminRole = Role::query()->where('slug', 'admin')->first();

            if ($adminRole) {
                $adminRoleId = $adminRole->getKey();

                $userHasAdminRole = $user->roles()->whereKey($adminRoleId)->exists();
                $tryingToRemoveAdminRole = in_array($adminRoleId, $removedRoles, true);

                if ($userHasAdminRole && $tryingToRemoveAdminRole) {
                    Toast::error('Нельзя удалить роль администратора у пользователя.');

                    return redirect()->back()->withInput();
                }
            }
        }

        if (!empty($removedRoles)) {
            event(new UserRoleDeletedEvent($user, $removedRoles));
        }
        if (!empty($addedRoles)) {
            event(new UserRoleAddEvent($user, $addedRoles));
        }

        $user->replaceRoles($roles);

        Toast::info(__('User was saved.'));

        return redirect()->route('platform.systems.users');
    }

    /**
     * @throws Exception
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remove(User $user)
    {
        $user->delete();

        Toast::info(__('User was removed'));

        return redirect()->route('platform.systems.users');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function loginAs(User $user)
    {
        Impersonation::loginAs($user);

        Toast::info(__('You are now impersonating this user'));

        return redirect()->route(config('platform.index'));
    }
}
