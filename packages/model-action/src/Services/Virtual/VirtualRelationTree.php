<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

use Illuminate\Database\Eloquent\Model;

abstract class VirtualRelationTree
{
    abstract public static function referTo(): ?VirtualReferTo;

    /**
     * @return class-string<Model>|null
     */
    abstract public static function model(): ?string;

    /**
     * @return VirtualRelation[]
     */
    abstract public static function relations(): array;
}
