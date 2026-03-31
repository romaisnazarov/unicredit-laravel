<?php

declare(strict_types=1);

namespace Tech\MainKernel\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class AbstractFilter implements FilterInterface
{
    protected const string LIMIT = 'limit';
    protected const string ACTIVE = 'active';

    public function __construct(
        private array $queryParams = []
    ) {
    }

    abstract protected function getCallbacks(): array;

    public function apply(Builder $builder): Builder
    {
        $this->before($builder);

        foreach ($this->getCallbacks() as $name => $callback) {
            if (isset($this->queryParams[$name])) {
                $callback($builder, $this->queryParams[$name], $this->queryParams);
            }
        }

        return $builder;
    }

    /**
     * @template TModel of Model
     *
     * @param Builder<TModel> $builder
     */
    protected function before(Builder $builder): void
    {
    }

    protected function getQueryParam(string $key, $default = null): mixed
    {
        return $this->queryParams[$key] ?? $default;
    }

    protected function removeQueryParam(string ...$keys): self
    {
        foreach ($keys as $key) {
            unset($this->queryParams[$key]);
        }

        return $this;
    }

    /**
     * @template TModel of Model
     *
     * @param Builder<TModel> $builder
     */
    public function limit(Builder $builder, int $value): void
    {
        $builder->limit($value);
    }

    /**
     * @template TModel of Model
     *
     * @param Builder<TModel> $builder
     */
    public function active(Builder $builder, bool|int $value): void
    {
        $builder->where(self::ACTIVE, $value);
    }
}
