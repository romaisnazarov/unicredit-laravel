<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree;

use Tech\Model\Action\Services\Virtual\VirtualReferTo;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualRelationTree;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\RelationTree\PageBuilderRelationTree;
use Tech\Various\Content\RelationTree\Factory\BenefitRelationFactory;
use Tech\Various\Content\RelationTree\Factory\InformationRelationFactory;
use Tech\Various\Content\RelationTree\Factory\OfferRelationFactory;
use Tech\Various\Content\RelationTree\Factory\ProgramCategoryRelationFactory;
use Tech\Various\Content\RelationTree\Factory\ProgramRelationFactory;
use Tech\Various\Content\RelationTree\Factory\UniversalCardRelationFactory;

class PageSectionBuilderRelationTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return PageSectionBuilder::class;
    }

    public static function relations(): array
    {
        return [
            UniversalCardRelationFactory::getRelation(),
            OfferRelationFactory::getRelation(),
            ProgramCategoryRelationFactory::getRelation(),
            ProgramRelationFactory::getRelation(),
            InformationRelationFactory::getRelation(),
            BenefitRelationFactory::getRelation(),
            new VirtualRelation('partners'),
        ];
    }


    public static function referTo(): ?VirtualReferTo
    {
        return new VirtualReferTo(PageBuilderRelationTree::class, 'sections');
    }
}
