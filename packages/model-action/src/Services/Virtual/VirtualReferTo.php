<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

readonly class VirtualReferTo
{
    /**
     * @var class-string<VirtualRelationTree> $relationTree
     * */
    public function __construct(
        public string $relationTree,
        public string $relationName
    ) {
    }

    public function getKey(): string
    {
        return implode('_', [$this->relationTree, $this->relationName]);
    }
}
