<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services;

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Tech\Model\Action\Services\Virtual\RelationCloneStrategy;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Throwable;

class ModelCloner
{
    public function __construct(
        protected VirtualTreeRegistry $registry,
        protected Connection          $connection,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function deepClone(Model $model, array $overrides = []): ?Model
    {
        return $this->connection->transaction(fn () => $this->cloneRecursive($model, $overrides, $this->registry->getRelationsFor($model)));
    }

    public function cloneRecursive(Model $model, array $overrides, array $relations): Model
    {
        $cloned = $model->replicate();
        $cloned->forceFill($overrides);
        $cloned->push();

        foreach ($relations as $relationDescriptor) {
            /** @var VirtualRelation $relationDescriptor */
            $relationName = $relationDescriptor->name;

            $relation = method_exists($model, $relationName)
                ? $model->$relationName()
                : ($relationDescriptor->relationCallback)($model);

            $clonedRelation = method_exists($cloned, $relationName)
                ? $cloned->$relationName()
                : ($relationDescriptor->relationCallback)($cloned);

            if ($relationDescriptor->handler) {
                $handler = app($relationDescriptor->handler);
                if ($handler instanceof RelationCloneStrategy) {
                    $handler->handle($relation, $clonedRelation, $cloned, $relationDescriptor);
                    continue;
                }
            }

            $closure = match (true) {
                $relation instanceof HasOne || $relation instanceof MorphOne => function () use ($cloned, $relation, $relationDescriptor): void {
                    $related = $relation->getResults();
                    if ($related && $relationDescriptor->cascade) {
                        $foreignKey = $relationDescriptor->foreignKeyOverride ?? $relation->getForeignKeyName();
                        $this->cloneRecursive($related, [$foreignKey => $cloned->getKey()], $relationDescriptor->getRelations());
                    }
                },
                $relation instanceof HasMany || $relation instanceof MorphMany => function () use ($cloned, $relation, $relationDescriptor): void {
                    foreach ($relation->getResults() as $related) {
                        if ($relationDescriptor->cascade) {
                            $foreignKey = $relationDescriptor->foreignKeyOverride ?? $relation->getForeignKeyName();
                            $this->cloneRecursive($related, [$foreignKey => $cloned->getKey()], $relationDescriptor->getRelations());
                        }
                    }
                },
                $relation instanceof BelongsToMany => function () use ($clonedRelation, $relation, $relationDescriptor): void {
                    $relatedItems = $relation->getResults();
                    $clonedIds = [];

                    foreach ($relatedItems as $related) {
                        $clone = $relationDescriptor->cascade
                            ? $this->cloneRecursive($related, [], $relationDescriptor->getRelations())
                            : $related;

                        $clonedIds[] = $clone->getKey();
                    }

                    $clonedRelation->detach();
                    $clonedRelation->attach($clonedIds);
                },

                $relation instanceof BelongsTo => function () use ($cloned, $relation, $relationDescriptor): void {
                    $related = $relation->getResults();

                    if ($related && $relationDescriptor->cascade) {
                        $clonedParent = $this->cloneRecursive($related, [], $relationDescriptor->getRelations());

                        $foreignKey = $relation->getForeignKeyName();
                        $cloned->setAttribute($foreignKey, $clonedParent->getKey());
                        $cloned->save();
                    }
                },
            };

            $closure();
        }

        return $cloned;
    }
}
