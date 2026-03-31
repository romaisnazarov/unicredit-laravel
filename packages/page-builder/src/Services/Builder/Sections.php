<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder;

/**
 * @phpstan-type ViewContractByViewCode array<string, class-string<ViewContract>>
 */
final class Sections
{
    /** @var ViewContractByViewCode */
    private array $sections = [];

    /**
     * @param class-string<ViewContract> $view
     */
    public function add(string $view): self
    {
        $this->sections[$view::slug()] = $view;
        return $this;
    }

    /**
     * @return ViewContractByViewCode
     */
    public function get(): array
    {
        return $this->sections;
    }

    public function getByType(string $type): ?string
    {
        return $this->sections[$type] ?? null;
    }
}
