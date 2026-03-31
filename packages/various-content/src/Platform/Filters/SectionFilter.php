<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Filters;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Relation;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

final class SectionFilter extends Filter
{
    /**
     * The displayable name of the filter.
     */
    public function name(): string
    {
        return 'Секция';
    }

    /**
     * @return string[]|null
     */
    public function parameters(): ?array
    {
        return ['section_id'];
    }

    /**
     * Apply to a given Eloquent query builder.
     *
     * @param Builder<PageSectionBuilder> $builder
     * @return Builder<PageSectionBuilder>
     */
    public function run(Builder $builder): Builder
    {
        return $builder->whereRelation('sections', 'page_section_builder_id', $this->request->get('section_id'));
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     *
     * @throws BindingResolutionException
     */
    public function display(): iterable
    {
        return [
            Relation::make('section_id')
                ->fromModel(PageSectionBuilder::class, 'type', 'id')
                ->allowEmpty()
                ->value($this->request->get('section_id'))
                ->title('Секция'),
        ];
    }

    public function value(): string
    {
        $valueName = PageSectionBuilder::query()
            ->where('id', $this->request->get('section_id'))
            ->first()
            ?->name;

        return $this->name().': '.$valueName->full_title();
    }
}
