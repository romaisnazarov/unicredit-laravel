<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

interface RelationDeleteStrategy
{
    public function handleDelete(Relation $relation, Model $clonedParent, VirtualRelation $relationDescriptor): void;
}
