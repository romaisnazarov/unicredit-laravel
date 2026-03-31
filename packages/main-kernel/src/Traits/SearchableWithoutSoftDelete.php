<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

trait SearchableWithoutSoftDelete
{
    use \Laravel\Scout\Searchable;

    /**
     * Переопределяем метод чтобы избежать конфликта с NodeTrait
     */
    public function usesSoftDelete(): false
    {
        // Scout вернет true/false для мягкого удаления
        // NodeTrait тоже использует этот метод
        // Возвращаем false чтобы избежать конфликта
        return false;
    }
}
