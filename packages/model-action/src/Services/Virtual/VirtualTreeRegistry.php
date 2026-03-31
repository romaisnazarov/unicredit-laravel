<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

use Illuminate\Database\Eloquent\Model;

class VirtualTreeRegistry
{
    /** @var array<class-string<VirtualRelationTree>> */
    protected array $trees = [];

    public function register(string $treeClass): self
    {
        $this->trees[] = $treeClass;
        return $this;
    }

    public function getRelationsFor(Model $model): array
    {
        $map = [];

        foreach ($this->trees as $tree) {
            if ($refer = $tree::referTo()) {
                $map[$refer->getKey()][] = [$tree, $tree::relations()];
            }
        }

        $resRelations = [];

        foreach ($this->trees as $tree) {
            if ($tree::model() !== $model::class) {
                continue;
            }

            $relations = $tree::relations();

            foreach ($relations as $relation) {
                $this->collectChildren($map, $tree, $relation);
            }

            $resRelations = [
                ...$resRelations,
                ...$relations
            ];
        }

        return $resRelations;
    }

    /**
     * @param array<string, array{class-string<VirtualRelationTree>, VirtualRelation[]}> $map
     * @param class-string<VirtualRelationTree> $parentTree
     * @param array<string, bool> $visited
     */
    protected function collectChildren(array $map, string $parentTree, VirtualRelation $relation, array &$visited = []): void
    {
        $key = new VirtualReferTo($parentTree, $relation->name)->getKey();

        if (isset($visited[$key])) {
            return;
        }

        $visited[$key] = true;

        if (!isset($map[$key])) {
            return;
        }

        foreach ($map[$key] as [$childTree, $childRelations]) {
            foreach ($childRelations as $childRelation) {
                $relation->relation($childRelation);
                $this->collectChildren($map, $childTree, $childRelation, $visited);
            }
        }
    }
}
