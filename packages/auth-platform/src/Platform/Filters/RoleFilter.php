<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Platform\Models\Role;
use Orchid\Screen\Fields\Select;

final class RoleFilter extends Filter
{
    private static ?array $rolesInRequest = null;

    /**
     * The displayable name of the filter.
     */
    public function name(): string
    {
        return __('Roles');
    }

    /**
     * The array of matched parameters.
     */
    public function parameters(): array
    {
        return ['role'];
    }

    /**
     * Apply to a given Eloquent query builder.
     */
    public function run(Builder $builder): Builder
    {
        return $builder->whereHas('roles', function (Builder $query): void {
            $query->where('slug', $this->request->get('role'));
        });
    }

    /**
     * Get the display fields.
     */
    public function display(): array
    {
        // For query duplicate problem: select "name", "slug" from "roles"
        if (self::$rolesInRequest === null) {
            self::$rolesInRequest = Role::query()
                ->select('name', 'slug')
                ->get()
                ->pluck('name', 'slug')
                ->toArray();
        }

        return [
            Select::make('role')
                ->options(self::$rolesInRequest)
                ->empty()
                ->value($this->request->get('role'))
                ->title(__('Roles')),
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        return $this->name().': '.Role::where('slug', $this->request->get('role'))->first()->name;
    }
}
