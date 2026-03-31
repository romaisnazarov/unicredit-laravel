<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Page\Builder\RelationTree\Factory\TranslationAttachmentRelationFactory;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferCategory;

class OfferRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('offer_categories', relationCallback: static fn (Model $model): HasMany => $model->hasMany(OfferCategory::class, 'page_section_builder_id'))
            ->relation(new VirtualRelation('translations'))
            ->relation(new VirtualRelation('offers', relationCallback: static fn (Model $model): HasMany => $model->hasMany(Offer::class, 'offer_category_id'))->relation(TranslationAttachmentRelationFactory::getRelation()));
    }
}
