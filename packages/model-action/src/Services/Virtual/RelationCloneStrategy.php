<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

interface RelationCloneStrategy
{
    public function handle(Relation $relation, Relation $clonedRelation, Model $clonedParent, VirtualRelation $relationDescriptor): void;
}
