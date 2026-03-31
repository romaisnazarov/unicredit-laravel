<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree;

use Tech\Model\Action\Services\Virtual\VirtualReferTo;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualRelationTree;
use Tech\Page\Builder\RelationTree\PageSectionBuilderRelationTree;
use Tech\Various\Content\Models\Banners\Banner;

class BannerRelationTree extends VirtualRelationTree
{
    public static function referTo(): ?VirtualReferTo
    {
        return new VirtualReferTo(PageSectionBuilderRelationTree::class, 'banners');
    }

    public static function model(): ?string
    {
        return Banner::class;
    }

    public static function relations(): array
    {
        return [
            new VirtualRelation('translations')
                ->relation(new VirtualRelation('attachments')),
        ];
    }
}
