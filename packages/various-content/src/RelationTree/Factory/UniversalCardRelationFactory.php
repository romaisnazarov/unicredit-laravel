<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Illuminate\Database\Eloquent\Model;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\RelationTree\Factory\TranslationAttachmentRelationFactory;
use Tech\Various\Content\Models\UniversalCards\PageSectionBuilderUniversalCardCategory;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;

class UniversalCardRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation(
            'universal_card_categories',
            relationCallback: static fn (Model $model) => $model->belongsToMany(
                UniversalCardSectionCategory::class,
                app(PageSectionBuilderUniversalCardCategory::class)->getTable(),
                'page_section_builder_id',
                'category_card_id'
            )
        )->relation(new VirtualRelation('cards')->relation(TranslationAttachmentRelationFactory::getRelation()));
    }
}
