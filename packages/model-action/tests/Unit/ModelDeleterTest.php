<?php

declare(strict_types=1);

namespace Tests\Tech\Model\Action\Unit;

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Mockery;
use PHPUnit\Framework\TestCase;
use Tech\Model\Action\Services\ModelDeleter;
use Tech\Model\Action\Services\Virtual\RelationDeleteStrategy;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Throwable;

class ModelDeleterTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_deletes_model_without_relations(): void
    {
        $deleted = false;
        $model = Mockery::mock(Model::class);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deleted): void {
            $deleted = true;
        });

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);

        $this->assertTrue($deleted);
    }

    public function test_deletes_has_one_relation_with_cascade(): void
    {
        $deleted = false;
        $related = Mockery::mock(Model::class);
        $related->shouldReceive('delete')->once();

        $relation = Mockery::mock(HasOne::class);
        $relation->shouldReceive('getResults')->andReturn($related);

        $model = Mockery::mock(Model::class);
        $model->shouldReceive('relation')->andReturn($relation);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deleted): void {
            $deleted = true;
        });

        $virtual = new VirtualRelation(
            name: 'relation',
            relationCallback: static fn ($model) => $model->relation(),
            cascade: true
        );

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$virtual]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);
        $this->assertTrue($deleted);
    }

    public function test_detaches_belongs_to_many(): void
    {
        $deleted = false;
        $relation = Mockery::mock(BelongsToMany::class);
        $relation->shouldReceive('detach')->once();

        $model = Mockery::mock(Model::class);
        $model->shouldReceive('relation')->andReturn($relation);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deleted): void {
            $deleted = true;
        });

        $virtual = new VirtualRelation(
            name: 'relation',
            relationCallback: static fn ($model) => $model->relation(),
            cascade: false
        );

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$virtual]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);
        $this->assertTrue($deleted);
    }

    /**
     * @throws Throwable
     */
    public function test_deletes_has_many_relations_with_cascade(): void
    {
        $deletedRelated1 = false;
        $deletedRelated2 = false;
        $deletedModel = false;
        $related1 = Mockery::mock(Model::class);
        $related2 = Mockery::mock(Model::class);
        $related1->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deletedRelated1): void {
            $deletedRelated1 = true;
        });
        $related2->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deletedRelated2): void {
            $deletedRelated2 = true;
        });

        $relation = Mockery::mock(HasMany::class);
        $relation->shouldReceive('getResults')->andReturn([$related1, $related2]);

        $model = Mockery::mock(Model::class);
        $model->shouldReceive('relation')->andReturn($relation);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deletedModel): void {
            $deletedModel = true;
        });

        $virtual = new VirtualRelation(
            name: 'relation',
            relationCallback: static fn ($model) => $model->relation(),
            cascade: true
        );

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$virtual]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);

        $this->assertTrue($deletedRelated1);
        $this->assertTrue($deletedRelated2);
        $this->assertTrue($deletedModel);
    }

    /**
     * @throws Throwable
     */
    public function test_handler_strategy_is_used_for_deletion(): void
    {
        $deleted = false;
        $strategy = Mockery::mock(RelationDeleteStrategy::class);
        $strategy->shouldReceive('handleDelete')->once();

        $relation = Mockery::mock(HasOne::class);

        $model = Mockery::mock(Model::class);
        $model->shouldReceive('relation')->andReturn($relation);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deleted): void {
            $deleted = true;
        });

        $virtual = new VirtualRelation(
            name: 'relation',
            handler: get_class($strategy),
            relationCallback: static fn ($model) => $model->relation()
        );

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$virtual]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        app()->instance(get_class($strategy), $strategy);

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);
        $this->assertTrue($deleted);
    }

    /**
     * @throws Throwable
     */
    public function test_deletes_belongs_to_relation_with_cascade(): void
    {
        $deletedRelated = false;
        $deletedModel = false;
        $related = Mockery::mock(Model::class);
        $related->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deletedRelated): void {
            $deletedRelated = true;
        });

        $relation = Mockery::mock(BelongsTo::class);
        $relation->shouldReceive('getResults')->andReturn($related);

        $model = Mockery::mock(Model::class);
        $model->shouldReceive('relation')->andReturn($relation);
        $model->shouldReceive('delete')->once()->andReturnUsing(static function () use (&$deletedModel): void {
            $deletedModel = true;
        });

        $virtual = new VirtualRelation(
            name: 'relation',
            relationCallback: static fn ($model) => $model->relation(),
            cascade: true
        );

        $registry = Mockery::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$virtual]);

        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($cb) => $cb());

        $deleter = new ModelDeleter($registry, $connection);
        $deleter->deepDelete($model);

        $this->assertTrue($deletedRelated);
        $this->assertTrue($deletedModel);
    }
}
