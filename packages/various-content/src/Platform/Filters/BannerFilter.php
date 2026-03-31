<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Filters;

use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Orchid\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;

class BannerFilter extends Filter
{
    /**
     * The displayable name of the filter.
     */
    public function name(): string
    {
        return 'Баннеры';
    }

    /**
     * @return string[]|null
     */
    public function parameters(): ?array
    {
        return ['title'];
    }

    /**
     * Apply to a given Eloquent query builder.
     *
     * @throws CircularDependencyException
     * @throws EntryNotFoundException
     */
    public function run(Builder $builder): Builder
    {
        $title = $this->request->get('title');

        if (!empty($title)) {
            return $builder->whereHas('translation_or_default', static function ($query) use ($title): void {
                $query
                    ->where('title', 'ILIKE', '%'.$title.'%')
                    ->orWhere('admin_title', 'ILIKE', '%'.$title.'%');
            });
        }

        return $builder;
    }

    /**
     * @return Field[]
     *
     * @throws CircularDependencyException
     * @throws EntryNotFoundException
     */
    public function display(): array
    {
        return [
            Input::make('title')
                ->title('Заголовок')
                ->placeholder('Поиск по заголовку...')
                ->value($this->request->get('title'))
                ->autocomplete('off'),
        ];
    }
}
