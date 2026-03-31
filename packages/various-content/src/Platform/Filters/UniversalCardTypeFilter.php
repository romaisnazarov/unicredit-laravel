<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Filters;

use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Orchid\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;

class UniversalCardTypeFilter extends Filter
{
    /**
     * The displayable name of the filter.
     */
    public function name(): string
    {
        return 'Универсальные карточки';
    }

    /**
     * @return string[]|null
     */
    public function parameters(): ?array
    {
        return ['title', 'id'];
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
        $id = $this->request->get('id');

        if (!empty($title)) {
            $builder->where('title', 'ILIKE', '%'.$title.'%');
        }

        if (!empty($id)) {
            $builder->where('id', $id);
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

            Input::make('id')
                ->title('ID')
                ->placeholder('Поиск по ID...')
                ->value($this->request->get('id'))
                ->autocomplete('off'),
        ];
    }
}
