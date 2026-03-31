<?php

declare(strict_types=1);

namespace Tech\Page\Builder\RelationTree\Factory;

use Tech\Model\Action\Services\Virtual\VirtualRelation;

class TranslationAttachmentRelationFactory
{
    public static function getRelation(): VirtualRelation
    {
        return new VirtualRelation('translations')
            ->relation(new VirtualRelation('attachments'));
    }
}
