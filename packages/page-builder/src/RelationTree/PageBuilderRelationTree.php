<?php

declare(strict_types=1);

namespace Tech\Page\Builder\RelationTree;

use Tech\Model\Action\Services\Virtual\VirtualReferTo;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualRelationTree;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

class PageBuilderRelationTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return PageBuilder::class;
    }

    public static function relations(): array
    {
        return [
            new VirtualRelation('sections'),
            new VirtualRelation('translations'),
        ];
    }

    public static function referTo(): ?VirtualReferTo
    {
        return null;
    }
}
