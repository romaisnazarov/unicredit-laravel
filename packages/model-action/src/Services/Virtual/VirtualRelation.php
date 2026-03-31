<?php

declare(strict_types=1);

namespace Tech\Model\Action\Services\Virtual;

use Closure;

class VirtualRelation
{
    private array $relations = [];
    /**
     * @param string $name Имя виртуального отношения (используется как ключ/название отношения)
     * @param string|null $handler Класс-стратегия
     * @param Closure|null $relationCallback Возвращает объект Illuminate\Database\Eloquent\Relations\Relation
     * @param bool $cascade Клонировать вложенные
     * @param string|null $foreignKeyOverride Перезаписать FK при клонировании
     */
    public function __construct(
        public string $name,
        public ?string $handler = null,
        public ?Closure $relationCallback = null,
        public bool $cascade = true,
        public ?string $foreignKeyOverride = null,
    ) {
    }

    public function relation(VirtualRelation $relation): self
    {
        $this->relations[] = $relation;
        return $this;
    }

    /**
     * @return array<VirtualRelation>
     */
    public function getRelations(): array
    {
        return $this->relations;
    }
}
