<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Illuminate\Database\Eloquent\Model;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\RelationTree\Factory\TranslationAttachmentRelationFactory;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Benefits\PageSectionBuilderBenefit;

class BenefitRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('benefits', relationCallback: static fn (Model $model) => $model->belongsToMany(
            Benefit::class,
            app(PageSectionBuilderBenefit::class)->getTable()
        ))
            ->relation(TranslationAttachmentRelationFactory::getRelation());
    }
}
