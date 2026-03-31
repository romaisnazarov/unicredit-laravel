<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Filters;

use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Orchid\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;

class DocumentFilter extends Filter
{
    /**
     * The displayable name of the filter.
     */
    public function name(): string
    {
        return 'Документы';
    }

    /**
     * @return string[]|null
     */
    public function parameters(): ?array
    {
        return ['title', 'filter_url', 'id'];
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
        $url = $this->request->get('filter_url');
        $id = $this->request->get('id');

        if (!empty($title)) {
            $builder->whereHas('translation_or_default', static function (Builder $query) use ($title): void {
                $query->where('admin_title', 'ILIKE', '%'.$title.'%')
                    ->orWhere('title', 'ILIKE', '%'.$title.'%');
            });
        }

        if (!empty($url)) {
            $path = $this->extractPathFromUrl($url);
            $builder->where(static function ($query) use ($path): void {
                $query->where('legacy_url', 'like', '%'.$path.'%')
                    ->orWhereHas('translation_or_default.attachments', static function (Builder $query) use ($path): void {
                        $query->whereRaw("CONCAT('/storage/', path, name, '.', extension) LIKE ?", ['%'.$path.'%'])
                            ->orWhereRaw("CONCAT('/', path, name, '.', extension) LIKE ?", ['%'.$path.'%']);
                    });
            });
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

            Input::make('filter_url')
                ->title('URL файла')
                ->placeholder('Поиск по URL...')
                ->value($this->request->get('filter_url'))
                ->autocomplete('off'),

            Input::make('id')
                ->title('ID')
                ->placeholder('Поиск по ID...')
                ->value($this->request->get('id'))
                ->autocomplete('off'),
        ];
    }

    private function extractPathFromUrl(string $url): string
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        $path = parse_url($url, PHP_URL_PATH);

        return $path ? mb_ltrim($path, '/') : $url;
    }
}
