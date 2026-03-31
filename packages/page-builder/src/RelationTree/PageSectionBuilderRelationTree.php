<?php

declare(strict_types=1);

namespace Tech\Page\Builder\RelationTree;

use Tech\Model\Action\Services\Virtual\VirtualReferTo;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualRelationTree;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\RelationTree\Handlers\PivotMenuTypeRelationStrategy;
use Tech\Various\Content\Commands\Clone\BannerStrategy;

class PageSectionBuilderRelationTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return PageSectionBuilder::class;
    }

    public static function relations(): array
    {
        return [
            new VirtualRelation('pivot_menu_types', PivotMenuTypeRelationStrategy::class),
            new VirtualRelation('translations')
                ->relation(new VirtualRelation('attachments')),
            new VirtualRelation('banners', handler: BannerStrategy::class)
        ];
    }

    public static function referTo(): ?VirtualReferTo
    {
        return new VirtualReferTo(PageBuilderRelationTree::class, 'sections');
    }
}
