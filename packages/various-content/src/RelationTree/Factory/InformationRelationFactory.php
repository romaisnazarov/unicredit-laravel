<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Illuminate\Database\Eloquent\Model;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\RelationTree\Factory\TranslationAttachmentRelationFactory;
use Tech\Various\Content\Models\Information\Information;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationTabSort;
use Tech\Various\Content\Models\Information\PageSectionBuilderInformation;

class InformationRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('information', relationCallback: static fn (Model $model) => $model->belongsToMany(
            Information::class,
            app(PageSectionBuilderInformation::class)->getTable()
        ))
            ->relation(
                new VirtualRelation('information_items', relationCallback: static fn (Model $model) => $model->hasMany(InformationItem::class))
                    ->relation(TranslationAttachmentRelationFactory::getRelation())
                    ->relation(DocumentRelationFactory::getRelation())
                    ->relation(ProgramRelationFactory::getRelation())
                    ->relation(new VirtualRelation('universalCardCategory'))
                    ->relation(new VirtualRelation('banners')->relation(TranslationAttachmentRelationFactory::getRelation()))
                    ->relation(new VirtualRelation('benefits')->relation(TranslationAttachmentRelationFactory::getRelation()))
            )
            ->relation(new VirtualRelation('tabs_sort', relationCallback: static fn (Model $model) => $model->hasMany(InformationTabSort::class)));
    }
}
