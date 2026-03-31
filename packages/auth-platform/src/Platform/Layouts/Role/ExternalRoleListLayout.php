<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\Role;

use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use ReflectionException;
use Tech\Auth\Platform\Enums\ExternalRoleSource;
use Tech\Auth\Platform\Models\ExternalRole;

//todo: check need and delete
final class ExternalRoleListLayout extends Table
{
    /** @var string */
    public $target = 'roles';

    /**
     * @return TD[]
     *
     * @throws ReflectionException
     */
    public function columns(): array
    {
        return [
            TD::make('name', __('Name'))
                ->cantHide()
                ->render(static fn (ExternalRole $role) => Link::make($role->name)
                    ->route('platform.systems.external.roles.edit', $role->getKey())),

            TD::make('external_id', __('Внешний ID'))
                ->cantHide(),

            TD::make('role.name', __('Роль в админ панели'))
                ->cantHide(),

            TD::make('source', __('Источник'))
                ->render(static fn (ExternalRole $role) => $role->getAttribute('source') ? ExternalRoleSource::tryFrom($role->getAttribute('source'))->name() : '')
                ->cantHide(),

            TD::make('created_at', __('Created'))
                ->usingComponent(DateTimeSplit::class)
                ->align(TD::ALIGN_RIGHT),

            TD::make('updated_at', __('Last edit'))
                ->usingComponent(DateTimeSplit::class)
                ->align(TD::ALIGN_RIGHT)
                ->sort(),
        ];
    }
}
