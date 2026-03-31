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
use Tech\Model\Action\Services\Virtual\RelationDeleteStrategy;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Throwable;

class ModelDeleter
{
    public function __construct(
        protected VirtualTreeRegistry $registry,
        protected Connection $connection,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function deepDelete(Model $model): void
    {
        $this->connection->transaction(fn () => $this->deleteRecursive($model, $this->registry->getRelationsFor($model)));
    }

    protected function deleteRecursive(Model $model, array $relations): void
    {
        foreach ($relations as $relationDescriptor) {
            /** @var VirtualRelation $relationDescriptor */
            $relationName = $relationDescriptor->name;

            $relation = method_exists($model, $relationName)
                ? $model->$relationName()
                : ($relationDescriptor->relationCallback)($model);

            if ($relationDescriptor->handler) {
                $handler = app($relationDescriptor->handler);
                if ($handler instanceof RelationDeleteStrategy) {
                    $handler->handleDelete($relation, $model, $relationDescriptor);
                    continue;
                }
            }

            match (true) {
                $relation instanceof HasOne || $relation instanceof MorphOne => $this->deleteHasOne($relation, $relationDescriptor),
                $relation instanceof HasMany || $relation instanceof MorphMany => $this->deleteHasMany($relation, $relationDescriptor),
                $relation instanceof BelongsToMany => $this->detachBelongsToMany($relation),
                $relation instanceof BelongsTo => $this->deleteBelongsTo($relation, $relationDescriptor),
                default => null
            };
        }

        $model->delete();
    }

    protected function deleteHasOne(HasOne|MorphOne $relation, VirtualRelation $descriptor): void
    {
        $related = $relation->getResults();
        if ($related && $descriptor->cascade) {
            $this->deleteRecursive($related, $descriptor->getRelations());
        }
    }

    protected function deleteHasMany(HasMany|MorphMany $relation, VirtualRelation $descriptor): void
    {
        foreach ($relation->getResults() as $related) {
            if ($descriptor->cascade) {
                $this->deleteRecursive($related, $descriptor->getRelations());
            }
        }
    }

    protected function detachBelongsToMany(BelongsToMany $relation): void
    {
        $relation->detach();
    }

    protected function deleteBelongsTo(BelongsTo $relation, VirtualRelation $descriptor): void
    {
        $related = $relation->getResults();
        if ($related && $descriptor->cascade) {
            $this->deleteRecursive($related, $descriptor->getRelations());
        }
    }
}
