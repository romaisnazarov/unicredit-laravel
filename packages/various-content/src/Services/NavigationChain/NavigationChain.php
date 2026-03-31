<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\NavigationChain;

final class NavigationChain
{
    private array $navigation = [];

    public function add(NodeChain $node): self
    {
        $this->navigation[$node->getRouteName()] = $node;
        return $this;
    }

    /**
     * @param array<NodeChain> $nodes
     * */
    public function multiAdd(array $nodes): self
    {
        foreach ($nodes as $node) {
            $this->navigation[$node->getRouteName()] = $node;
        }

        return $this;
    }

    public function getNavigation(): array
    {
        return $this->navigation;
    }

    public function deleteNode(string $routeName): self
    {
        unset($this->navigation[$routeName]);
        return $this;
    }

    public function deleteLastNode(): self
    {
        $keyLastNode = array_key_last($this->navigation);
        if ($keyLastNode !== null) {
            $this->deleteNode($keyLastNode);
        }

        return $this;
    }
}
