<?php

declare(strict_types=1);

namespace Tech\Various\Content\RelationTree\Factory;

use Tech\Model\Action\Services\Virtual\VirtualRelation;

class DocumentRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('documents')
            ->relation(
                new VirtualRelation('translations')
                    ->relation(new VirtualRelation('attachments'))
            );
    }
}
