<?php

declare(strict_types=1);

namespace Tech\Page\Builder\RelationTree\Handlers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tech\Model\Action\Services\ModelCloner;
use Tech\Model\Action\Services\Virtual\RelationCloneStrategy;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\Model\MenuTypePageSectionBuilder;

class PivotMenuTypeRelationStrategy implements RelationCloneStrategy
{
    public function __construct(
        protected ModelCloner $modelCloner,
        protected MenuTypePageSectionBuilder $menuTypePageSectionBuilder,
    ) {
    }


    public function handle(Relation $relation, Relation $clonedRelation, Model $clonedParent, VirtualRelation $relationDescriptor): void
    {
        match (true) {
            $relation instanceof HasMany => $this->hasMany($relation, $clonedParent, $relationDescriptor)
        };
    }

    private function hasMany(Relation $relation, Model $clonedParent): void
    {
        /**
         * @var $related MenuTypePageSectionBuilder
         * */
        foreach ($relation->getResults() as $related) {
            $related->setAttribute(
                $relation->getForeignKeyName(),
                $clonedParent->getKey()
            );

            $this->menuTypePageSectionBuilder->insert($related->toArray());
        }
    }
}
