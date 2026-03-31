<?php

declare(strict_types=1);

namespace Tech\Various\Content\Commands\Clone;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tech\Model\Action\Services\ModelCloner;
use Tech\Model\Action\Services\Virtual\RelationCloneStrategy;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Various\Content\Repositories\Banners\PageSectionBuilderBannerRepository;

class BannerStrategy implements RelationCloneStrategy
{
    public function __construct(
        protected ModelCloner $cloner,
        protected PageSectionBuilderBannerRepository $sectionBannerRepo,
    ) {
    }

    public function handle(Relation $relation, Relation $clonedRelation, Model $clonedParent, VirtualRelation $relationDescriptor): void
    {
        match (true) {
            $relation instanceof BelongsToMany || $relation instanceof MorphToMany => $this->toMany($relation, $clonedParent, $relationDescriptor)
        };
    }

    private function toMany(Relation $relation, Model $clonedParent, VirtualRelation $relationDescriptor): void
    {
        $relatedItems = $relation->getResults();
        if ($relatedItems->isEmpty()) {
            return;
        }

        $clonedItems = [];

        foreach ($relatedItems as $related) {
            $clone = $this->cloner->cloneRecursive($related, [], $relationDescriptor->getRelations());
            $sort = $clone?->getAttribute('pivot')?->getAttribute('sort') ?? 0;
            $template = $clone?->getAttribute('pivot')?->getAttribute('template');
            $clonedItems[] = [
                'page_section_builder_id' => $clonedParent->getKey(),
                'banner_id' => $clone->getKey(),
                'sort'     => $sort,
                'template' => $template,
            ];
        }

        $this->sectionBannerRepo->multiInsert($clonedItems);
    }
}
