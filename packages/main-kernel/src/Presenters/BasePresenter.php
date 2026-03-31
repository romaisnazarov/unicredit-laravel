<?php

declare(strict_types=1);

namespace Tech\MainKernel\Presenters;

use Laravel\Scout\Builder as ScoutBuilder;
use Orchid\Screen\Contracts\Searchable;
use Orchid\Support\Presenter;
use Illuminate\Database\Eloquent\Model;
use Log;
use LogicException;

/**
 * Базовый презентер для Orchid, объединяющий общие методы Searchable.
 *
 * Предоставляет стандартную реализацию интерфейса Searchable и базовую
 * обработку логики для Orchid поиска.
 *
 * Наследники должны переопределить:
 * - label(): string — метку раздела
 * - title(): string — заголовок результата
 * - subTitle(): string — подзаголовок
 * - url(): string — ссылка на объект
 */
abstract class BasePresenter extends Presenter implements Searchable
{
    /** Количество элементов, показываемых в поиске Orchid. */
    protected int $perPageSearch = 5;

    /**
     * Метка раздела (например: "Документы", "Страницы").
     */
    abstract public function label(): string;

    /**
     * Заголовок результата поиска.
     */
    abstract public function title(): string;

    /**
     * Подзаголовок результата поиска.
     */
    abstract public function subTitle(): string;

    /**
     * URL для перехода при клике.
     */
    abstract public function url(): string;

    /**
     * Иконка или превью изображения (опционально).
     */
    public function image(): ?string
    {
        return null;
    }

    /**
     * Количество результатов, показываемых в поиске.
     */
    public function perSearchShow(): int
    {
        return $this->perPageSearch;
    }

    /**
     * Унифицированный метод построения поискового запроса через Scout.
     */
    public function searchQuery(?string $query = null): ScoutBuilder
    {
        $entity = $this->entity;

        if (!$entity instanceof Model) {
            throw new LogicException('Entity в Presenter должна быть экземпляром модели Eloquent.');
        }

        Log::debug(static::class." searchQuery()", [
            'entity_id' => $entity->getKey(),
            'entity_type' => get_class($entity),
            'query' => $query,
        ]);

        $builder = $entity->search($query);

        Log::debug(static::class." searchQuery() — builder создан", [
            'builder_class' => get_class($builder),
        ]);

        return $builder;
    }

    /**
     * Универсальный метод для получения заголовка.
     * Потомки могут переопределить.
     */
    protected function getTitle(): string
    {
        return (string)($this->entity->tod?->title ?? '');
    }

    /**
     * Безопасно загружает отношение, если оно не загружено.
     */
    protected function ensureLoaded(string ...$relations): void
    {
        $this->entity->loadMissing($relations);
    }
}
