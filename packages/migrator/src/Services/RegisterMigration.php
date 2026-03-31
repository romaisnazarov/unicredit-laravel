<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

final class RegisterMigration
{
    private array $migrations = [];

    public function add(string $view): self
    {
        /**
         * @var AbstractMigrate $view
         * */
        $this->migrations[$view::slug()] = $view;
        return $this;
    }

    public function get(?string $category = null): array
    {
        if ($category) {
            $this->migrations = array_filter($this->migrations, static fn ($value, $key) => str_contains($key, $category), ARRAY_FILTER_USE_BOTH);
        }

        return $this->migrations;
    }

    public function getBySlug(string $slug): ?string
    {
        return $this->migrations[$slug] ?? null;
    }
}
