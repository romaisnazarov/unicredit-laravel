<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Laravel\Scout\Builder as ScoutBuilder;
use Laravel\Scout\Engines\Engine;
use InvalidArgumentException;
use Log;

/**
 * Кастомный движок Scout для работы с UUID и реляционной БД.
 *
 * Особенности:
 * - Поддержка UUID идентификаторов (как строки)
 * - Хранение индекса в реляционной БД (таблица searchables по умолчанию)
 * - Интеграция с Orchid Admin (совместимость возвращаемых типов)
 * - Автоматическое обновление индекса при изменениях (после коммита транзакции)
 */
class ScoutUuidDatabaseEngine extends Engine
{
    private const MAX_VALUE_LENGTH = 10000;

    public function __construct(
        protected ConnectionInterface $connection,
        protected string $table = 'searchables'
    ) {
    }

    /**
     * Обновление поискового индекса для коллекции моделей.
     *
     * @param Collection<int, Model> $models
     */
    public function update($models): void
    {
        Log::debug('Scout: начало обновления индекса', [
            'models_count' => $models instanceof Collection ? $models->count() : (is_array($models) ? count($models) : 0),
            'transaction_level' => $this->connection->transactionLevel(),
        ]);

        // Если внутри транзакции — отложим обновление до afterCommit
        if ($this->connection->transactionLevel() > 0) {
            $this->connection->afterCommit(function () use ($models): void {
                $this->processModelsUpdate($models);
            });

            return;
        }

        $this->processModelsUpdate($models);
    }

    /**
     * Проход по коллекции моделей и обновление индекса каждой.
     *
     * @param Collection<int, Model>|array $models
     */
    protected function processModelsUpdate($models): void
    {
        $collect = $models instanceof Collection ? $models : collect($models);

        $collect->each(function (Model $model): void {
            $this->updateModelIndex($model);
        });
    }

    /**
     * Обновление индекса для одной модели:
     * - удаляет старые записи
     * - готовит и вставляет новые
     */
    protected function updateModelIndex(Model $model): void
    {
        $modelClass = $this->getModelClass($model);
        $modelId = (string) $model->getKey();

        Log::debug('Scout: обновление индекса модели', [
            'model_id' => $modelId,
            'model_type' => $modelClass,
        ]);

        $this->connection->table($this->table)
            ->where('searchable_id', $modelId)
            ->where('searchable_type', $modelClass)
            ->delete();

        $searchData = $model->toSearchableArray();
        $records = $this->prepareSearchRecords($model, $searchData);

        if (!empty($records)) {
            // Вставляем батчем. При необходимости заменить на upsert.
            $this->connection->table($this->table)->insert($records);

            Log::debug('Scout: записи индекса добавлены', ['count' => count($records)]);
        }
    }

    /**
     * Подготовка массива записей для вставки в таблицу индекса.
     *
     * @param array<string,mixed> $searchData
     * @return array<int, array<string,mixed>>
     */
    protected function prepareSearchRecords(Model $model, array $searchData): array
    {
        $records = [];
        $modelClass = $this->getModelClass($model);
        $modelId = (string) $model->getKey();

        foreach ($searchData as $column => $value) {
            // Пропускаем сложные типы (массивы/объекты)
            if (is_array($value) || is_object($value)) {
                continue;
            }

            $stringValue = $this->normalizeValue((string) $value);

            if ($this->valueIsEmpty($stringValue)) {
                continue;
            }

            $records[] = [
                'type' => $modelClass,
                'searchable_id' => $modelId,
                'searchable_type' => $modelClass,
                'column' => (string) $column,
                'value' => $stringValue,
            ];
        }

        return $records;
    }

    /**
     * Нормализация строки для индексации: обрезка по максимальной длине (поддержка multibyte).
     */
    protected function normalizeValue(string $value): string
    {
        $value = (string) $value;

        if (mb_strlen($value) > self::MAX_VALUE_LENGTH) {
            return mb_substr($value, 0, self::MAX_VALUE_LENGTH);
        }

        return $value;
    }

    /**
     * Удаление наборов моделей из индекса.
     *
     * @param Collection<int, Model>|array $models
     */
    public function delete($models): void
    {
        $collect = $models instanceof Collection ? $models : collect($models);

        $collect->each(function (Model $model): void {
            $this->connection->table($this->table)
                ->where('searchable_id', (string) $model->getKey())
                ->where('searchable_type', $this->getModelClass($model))
                ->delete();
        });
    }

    /**
     * Выполнение поискового запроса — делегирует к performSearch.
     *
     * @return Collection<int, object>
     */
    public function search(ScoutBuilder $builder)
    {
        return $this->performSearch($builder);
    }

    /**
     * Пагинация результатов поиска.
     *
     * Алгоритм:
     * 1) Получаем список id (по условию)
     * 2) Пагинируем id
     * 3) Загружаем модели по id и возвращаем LengthAwarePaginator
     *
     * @param int $perPage
     * @param int $page
     * @return LengthAwarePaginator
     */
    public function paginate(ScoutBuilder $builder, $perPage, $page)
    {
        Log::debug('Scout: начало пагинации', [
            'model' => $this->getModelClass($builder->model),
            'query' => $builder->query,
            'per_page' => $perPage,
            'page' => $page,
        ]);

        $searchQuery = $this->buildSearchQuery($builder);

        // Получаем уникальные id, соответствующие запросу
        $searchResults = $searchQuery
            ->select('searchable_id')
            ->groupBy('searchable_id')
            ->get();

        $total = $searchResults->count();

        if ($total === 0) {
            return new LengthAwarePaginator(collect(), 0, (int) $perPage, (int) $page);
        }

        $offset = (((int) $page) - 1) * ((int) $perPage);

        $paginatedIds = $searchResults
            ->pluck('searchable_id')
            ->unique()
            ->slice($offset, (int) $perPage)
            ->values()
            ->all();

        // Сохраняем порядок загрузки по списку id (если важно — можно упорядочить по FIELD)
        $models = $builder->model
            ->whereIn($builder->model->getKeyName(), $paginatedIds)
            ->get();

        Log::debug('Scout: пагинация завершена', [
            'total' => $total,
            'loaded_models' => $models->count(),
        ]);

        return new LengthAwarePaginator($models, $total, (int) $perPage, (int) $page);
    }

    /**
     * Базовый поиск: возвращает коллекцию с searchable_type и searchable_id.
     *
     * @return Collection<int, object>
     */
    protected function performSearch(ScoutBuilder $builder): Collection
    {
        $results = $this->buildSearchQuery($builder)
            ->select('searchable_type', 'searchable_id')
            ->groupBy('searchable_type', 'searchable_id')
            ->get();

        Log::debug('Scout: поиск выполнен', [
            'results_count' => $results->count(),
        ]);

        return $results;
    }

    /**
     * Построение базового SQL-запроса к таблице индекса с учётом драйвера БД.
     *
     * Использует ILIKE для PostgreSQL и LIKE для остальных драйверов.
     *
     * @return QueryBuilder
     */
    protected function buildSearchQuery(ScoutBuilder $builder)
    {
        /** @var QueryBuilder $query */
        $query = $this->connection->table($this->table)
            ->where('searchable_type', $this->getModelClass($builder->model));

        if (!empty($builder->query)) {
            $driver = $this->connection->getDriverName();
            $operator = $this->operatorForDriver($driver);
            $query->where('value', $operator, '%'.$builder->query.'%');
        }

        return $query;
    }

    /**
     * Вспомогательный: оператор поиска в зависимости от драйвера.
     */
    protected function operatorForDriver(?string $driver): string
    {
        // PostgreSQL использует ILIKE для нечувствительности к регистру
        if ($driver && str_contains(mb_strtolower($driver), 'pgsql')) {
            return 'ILIKE';
        }

        // MySQL/MariaDB: COLLATE может решать регистронезависимость, но обычно LIKE достаточно
        return 'LIKE';
    }

    /**
     * Извлечение id из результатов поиска.
     *
     * @param iterable $results
     * @return Collection<int, string>
     */
    public function mapIds($results): Collection
    {
        return collect($results)->pluck('searchable_id')->filter()->unique()->values();
    }

    /**
     * Преобразование результатов поиска в коллекцию моделей.
     *
     * Поддерживаем:
     * - LengthAwarePaginator (в этом случае возвращаем коллекцию моделей внутри)
     * - Collection с уже загруженными моделями
     * - "Сырые" результаты (pluck id и загрузка моделей)
     *
     * @param string|Model $model
     * @return Collection<int, Model>
     */
    public function map(ScoutBuilder $builder, $results, $model)
    {
        Log::debug('Scout: преобразование результатов', [
            'results_type' => is_object($results) ? get_class($results) : gettype($results),
            'results_count' => $results instanceof Collection ? $results->count() : (is_array($results) ? count($results) : 0),
        ]);

        if ($results instanceof LengthAwarePaginator) {
            return $results->getCollection();
        }

        if ($results instanceof Collection && ($results->first() instanceof Model)) {
            return $results;
        }

        return $this->mapRawResults($results, $model);
    }

    /**
     * Резервная логика маппинга для "сырых" результатов (Query collection с searchable_id).
     *
     * @param iterable|Collection<int, object> $results
     * @param string|Model $model
     * @return Collection<int, Model>
     */
    protected function mapRawResults($results, $model): Collection
    {
        $results = $results instanceof Collection ? $results : collect($results);

        if ($results->isEmpty()) {
            return collect();
        }

        $objectIds = $results->pluck('searchable_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($objectIds)) {
            return collect();
        }

        // $model может быть экземпляром модели либо string классом
        if (is_string($model)) {
            $modelInstance = new $model();
        } elseif ($model instanceof Model) {
            $modelInstance = $model;
        } else {
            // Фолбек — пытаемся работать с builder->model, но сигнатура метода предполагает корректный вход
            throw new InvalidArgumentException('Model must be a class-string or Model instance.');
        }

        return $modelInstance->whereIn($modelInstance->getKeyName(), $objectIds)->get();
    }

    /**
     * Ленивый маппинг — в текущей реализации совпадает с обычным.
     *
     * @param string|Model $model
     * @return Collection<int, Model>
     */
    public function lazyMap(ScoutBuilder $builder, $results, $model)
    {
        return $this->map($builder, $results, $model);
    }

    /**
     * Полная очистка индекса для указанного типа модели.
     *
     * @param Model|string $model
     */
    public function flush($model): void
    {
        $type = is_string($model) ? $model : $this->getModelClass($model);

        $this->connection->table($this->table)
            ->where('searchable_type', $type)
            ->delete();
    }

    /**
     * Возвращает общее количество результатов для переданных результатов.
     * Нужно для совместимости с Orchid Search (показ "всех результатов").
     */
    public function getTotalCount($results): int
    {
        Log::debug('Scout: подсчет общего количества результатов', [
            'input_type' => is_object($results) ? get_class($results) : gettype($results),
        ]);

        if ($results instanceof LengthAwarePaginator) {
            return (int) $results->total();
        }

        if ($results instanceof Collection) {
            return $results->count();
        }

        return 0;
    }

    /**
     * Возвращает полное имя класса модели.
     */
    protected function getModelClass(Model $model): string
    {
        return get_class($model);
    }

    /**
     * Проверяет, является ли строковое значение пустым после trim.
     */
    protected function valueIsEmpty(string $value): bool
    {
        return $value === '' || mb_trim($value) === '';
    }

    /**
     * Методы интерфейса Engine — не используются в данной реализации,
     * но оставлены для совместимости (пустые реализации).
     */

    public function createIndex($name, array $options = []): void
    {
        // noop — при необходимости реализовать создание таблицы/индексов
    }

    public function deleteIndex($name): void
    {
        // noop — при необходимости реализовать удаление индексов
    }
}
