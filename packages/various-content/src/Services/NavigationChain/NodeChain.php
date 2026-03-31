<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\NavigationChain;

final class NodeChain
{
    private bool $removeParams = false;

    public function __construct(private string $title, private string $link, private string $routeName)
    {
    }

    public function removeParams(): self
    {
        $this->removeParams = true;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getLink(): string
    {
        if ($this->removeParams) {
            $explodeLink = explode('?', $this->link);
            return reset($explodeLink);
        }

        return $this->link;
    }

    public function getRouteName(): string
    {
        return $this->routeName;
    }
}
