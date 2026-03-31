<?php

declare(strict_types=1);

namespace Tests\Tech\Model\Action\Unit;

use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\TestCase;
use Tech\Model\Action\Services\Virtual\VirtualRelation;
use Tech\Model\Action\Services\Virtual\VirtualRelationTree;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Tech\Model\Action\Services\Virtual\VirtualReferTo;

class VirtualTreeRegistryTest extends TestCase
{
    public function testBuildsNestedRelationTreeCorrectly(): void
    {
        $registry = new VirtualTreeRegistry();
        $registry->register(RootTree::class);
        $registry->register(ChildTree::class);
        $registry->register(GrandChildTree::class);

        $model = new MainModel();

        $relations = $registry->getRelationsFor($model);

        $this->assertCount(1, $relations);
        $this->assertEquals('parent', $relations[0]->name);

        $children = $relations[0]->getRelations();
        $this->assertCount(1, $children);
        $this->assertEquals('child', $children[0]->name);

        $grandChildren = $children[0]->getRelations();
        $this->assertCount(1, $grandChildren);
        $this->assertEquals('grandchild', $grandChildren[0]->name);
    }
}

class MainModel extends Model
{
}

class RootTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return MainModel::class;
    }

    public static function referTo(): ?VirtualReferTo
    {
        return null;
    }

    public static function relations(): array
    {
        return [new VirtualRelation('parent')];
    }
}

class ChildTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return null;
    }

    public static function referTo(): ?VirtualReferTo
    {
        return new VirtualReferTo(RootTree::class, 'parent');
    }

    public static function relations(): array
    {
        return [new VirtualRelation('child')];
    }
}

class GrandChildTree extends VirtualRelationTree
{
    public static function model(): ?string
    {
        return null;
    }

    public static function referTo(): ?VirtualReferTo
    {
        return new VirtualReferTo(ChildTree::class, 'child');
    }

    public static function relations(): array
    {
        return [new VirtualRelation('grandchild')];
    }
}
