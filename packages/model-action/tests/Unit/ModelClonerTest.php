<?php

declare(strict_types=1);

namespace Tests\Tech\Model\Action\Unit;

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use PHPUnit\Framework\TestCase;
use Tech\Model\Action\Services\ModelCloner;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Mockery as m;
use Throwable;

class ModelClonerTest extends TestCase
{
    protected function tearDown(): void
    {
        m::close();
    }

    /**
     * @throws Throwable
     */
    public function testClonesModelWithoutRelations(): void
    {
        $model = m::mock(Model::class);
        $clone = m::mock(Model::class);

        $model->shouldReceive('replicate')->once()->andReturn($clone);
        $clone->shouldReceive('forceFill')->with([])->once()->andReturnSelf();
        $clone->shouldReceive('push')->once()->andReturnTrue();

        $registry = m::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->once()->with($model)->andReturn([]);

        $connection = m::mock(Connection::class);
        $connection->shouldReceive('transaction')->once()->andReturnUsing(static fn ($closure) => $closure());

        $cloner = new ModelCloner($registry, $connection);
        $result = $cloner->deepClone($model);

        $this->assertSame($clone, $result);
    }

    /**
     * @throws Throwable
     */
    public function testClonesHasOneRelationWithCascade(): void
    {
        $related = m::mock(Model::class);
        $model = m::mock(Model::class);
        $clone = m::mock(Model::class);

        $hasOne = m::mock(HasOne::class);
        $hasOne->shouldReceive('getResults')->once()->andReturn($related);
        $hasOne->shouldReceive('getForeignKeyName')->andReturn('model_id');

        $relation = new VirtualRelation(
            name: 'child',
            relationCallback: static fn ($model) => $hasOne,
            cascade: true
        );

        $model->shouldReceive('replicate')->andReturn($clone);
        $clone->shouldReceive('forceFill')->with([])->andReturnSelf();
        $clone->shouldReceive('push')->once();

        $model->shouldReceive('child')->andReturn($hasOne);
        $clone->shouldReceive('child')->andReturn($hasOne);

        $clone->shouldReceive('getKey')->once()->andReturn(42);

        $registry = m::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$relation]);
        $registry->shouldReceive('getRelationsFor')->with($related)->andReturn([]);

        $related->shouldReceive('replicate')->andReturn($related);
        $related->shouldReceive('forceFill')->with(['model_id' => 42])->andReturnSelf();
        $related->shouldReceive('push')->once();

        $connection = m::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($closure) => $closure());

        $cloner = new ModelCloner($registry, $connection);
        $result = $cloner->deepClone($model);

        $this->assertSame($clone, $result);
    }

    /**
     * @throws Throwable
     */
    public function testBelongsToIsClonedAndForeignKeySet(): void
    {
        $related = m::mock(Model::class);
        $clone = m::mock(Model::class);
        $model = m::mock(Model::class);

        $belongsTo = m::mock(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
        $belongsTo->shouldReceive('getResults')->andReturn($related);
        $belongsTo->shouldReceive('getForeignKeyName')->andReturn('parent_id');

        $relatedClone = m::mock(Model::class);
        $relatedClone->shouldReceive('getKey')->andReturn(10);

        $relation = new VirtualRelation(
            name: 'parent',
            relationCallback: static fn ($model) => $belongsTo,
            cascade: true
        );

        $model->shouldReceive('replicate')->andReturn($clone);
        $clone->shouldReceive('forceFill')->with([])->andReturnSelf();
        $clone->shouldReceive('push');
        $clone->shouldReceive('setAttribute')->with('parent_id', 10);
        $clone->shouldReceive('save');

        $model->shouldReceive('parent')->andReturn($belongsTo);
        $clone->shouldReceive('parent')->andReturn($belongsTo);

        $registry = m::mock(VirtualTreeRegistry::class);
        $registry->shouldReceive('getRelationsFor')->with($model)->andReturn([$relation]);
        $registry->shouldReceive('getRelationsFor')->with($related)->andReturn([]);

        $connection = m::mock(Connection::class);
        $connection->shouldReceive('transaction')->andReturnUsing(static fn ($closure) => $closure());

        $related->shouldReceive('replicate')->andReturn($relatedClone);
        $relatedClone->shouldReceive('forceFill')->with([])->andReturnSelf();
        $relatedClone->shouldReceive('push');

        $cloner = new ModelCloner($registry, $connection);
        $this->assertNotNull($cloner->deepClone($model));
    }
}
