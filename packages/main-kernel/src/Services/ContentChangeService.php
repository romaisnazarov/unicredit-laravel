<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Tech\MainKernel\Repositories\ContentChangeRepository;
use Tech\MainKernel\Traits\Translation;
use Tech\Migrator\Services\AbstractMigrate;

final readonly class ContentChangeService
{
    public function __construct(
        private ContentChangeRepository $repository,
        private CacheInvalidationService $cacheInvalidationService
    ) {
    }

    // === Основные методы для обработки событий ===
    public function handleModelEvent(Model $model, string $action): void
    {
        if ($this->shouldSkipSave()) {
            return;
        }

        $modelName = class_basename($model);
        $modelClass = get_class($model);

        if (str_contains($modelName, 'Translation')) {
            $modelClass = $this->getMainModelClass($modelClass) ?? $modelClass;
        }

        if (!$slug = $this->getSlugForModel($modelClass)) {
            return;
        }

        $key = $this->getModelKey($model, $modelName);
        $this->saveChange($modelClass, (string)$key, $slug, $action);
    }

    public function handleMassInsert(string $modelClass, array $data): void
    {
        if ($this->shouldSkipSave()) {
            return;
        }

        $model = new $modelClass();
        $filteredData = array_filter($data, static fn ($value) => !is_array($value) && (!is_string($value) || !json_validate($value)));

        if ($entry = $model->where($filteredData)->first()) {
            $this->handleModelEvent($entry, 'insert');
        }
    }

    public function handleMassDelete(string $modelClass, $id): void
    {
        if ($this->shouldSkipSave()) {
            return;
        }

        $model = new $modelClass();
        if ($entry = $model->find($id)) {
            $this->handleModelEvent($entry, 'deleted');
        } else {
            $this->handleManualOperation($modelClass, $id, 'deleted');
        }
    }

    public function handleManualUpdate(string $modelClass, $id): void
    {
        if ($this->shouldSkipSave()) {
            return;
        }

        $model = new $modelClass();
        if ($entry = $model->find($id)) {
            $this->handleModelEvent($entry, 'updated');
        } else {
            $this->handleManualOperation($modelClass, $id, 'updated');
        }
    }

    // === Методы для обработки SQL запросов ===
    public function saveContentChangeByQuery(QueryExecuted $query): void
    {
        if ($this->shouldSkipSave()) {
            return;
        }

        match (true) {
            str_contains($query->sql, 'insert into') => $this->handleInsertQuery($query),
            str_contains($query->sql, 'delete from') => $this->handleDeleteQuery($query),
            $this->isSortUpdateQuery($query) => $this->handleSortQuery($query),
            default => null,
        };
    }

    private function handleInsertQuery($query): void
    {
        $table = $this->extractTableNameFromSql($query->sql);
        if ($table && str_contains($table, 'translation')) {
            return;
        }
        if (!$modelClass = $this->getModelClassForTable($table)) {
            return;
        }

        foreach ($this->prepareInsertData($query) as $itemData) {
            $this->handleMassInsert($modelClass, $itemData);
        }
    }

    private function handleDeleteQuery($query): void
    {
        $table = $this->extractTableNameFromSql($query->sql);
        if (!$modelClass = $this->getModelClassForTable($table)) {
            return;
        }

        $ids = $this->extractIdsFromDeleteQuery($query);
        foreach ($ids as $id) {
            $this->handleMassDelete($modelClass, $id);
        }
    }

    private function handleSortQuery($query): void
    {
        $table = $this->extractTableNameFromSql($query->sql);
        if (!$table || !$modelClass = $this->getModelClassForTable($table)) {
            return;
        }

        $ids = $this->extractIdsFromSortQuery($query);
        foreach ($ids as $id) {
            $this->handleManualUpdate($modelClass, $id);
        }
    }

    // === Вспомогательные приватные методы ===
    private function handleManualOperation(string $modelClass, $id, string $action): void
    {
        $modelName = class_basename($modelClass);

        if (str_contains($modelName, 'Translation')) {
            $modelClass = $this->getMainModelClass($modelClass) ?? $modelClass;
        }

        if (!$slug = $this->getSlugForModel($modelClass)) {
            return;
        }

        $this->saveChange($modelClass, (string)$id, $slug, $action);
    }

    private function saveChange(string $modelClass, string $modelId, string $slug, string $action): void
    {
        try {
            $this->repository->saveChange($modelClass, $modelId, $slug, $action);
            $this->cacheInvalidationService->flushAppCache();
        } catch (Exception $e) {
            Log::error('Failed to save content change', [
                'model' => $modelClass,
                'id' => $modelId,
                'error' => $e->getMessage()
            ]);
        }
    }

    // === Методы для работы с SQL ===
    private function isSortUpdateQuery($query): bool
    {
        $sql = mb_strtolower($query->sql);
        return str_starts_with(mb_trim($sql), 'update') && str_contains($sql, 'set "sort"');
    }

    private function extractIdsFromSortQuery($query): array
    {
        $bindings = $query->bindings;
        return !empty($bindings) ? [end($bindings)] : [];
    }

    private function extractIdsFromDeleteQuery($query): array
    {
        $sql = mb_strtolower($query->sql);
        $bindings = $query->bindings;

        if (preg_match('/where\s+"?id"?\s*=\s*\?/', $sql, $matches)) {
            return $bindings ? [$bindings[0]] : [];
        }

        if (preg_match('/where\s+"?id"?\s+in\s*\(([\s?\-,]+)\)/', $sql, $matches)) {
            $placeholders = mb_substr_count($matches[1], '?');
            return array_slice($bindings, 0, $placeholders);
        }

        return [];
    }

    private function prepareInsertData($query): array
    {
        $fields = $this->extractFieldsFromInsertSql($query->sql);
        return $this->mapBindingsToFields($fields, $query->bindings);
    }

    private function extractTableNameFromSql(string $sql): ?string
    {
        if (preg_match('/insert into "([^"]+)"/', $sql, $matches)) {
            return $matches[1];
        }

        if (preg_match('/^(delete\s+from|update)\s+"([^"]+)"/', $sql, $matches)) {
            return $matches[2];
        }

        return null;
    }

    private function getModelClassForTable(?string $table): ?string
    {
        return array_find($this->getMigratedModels(), static fn ($modelClass) => new $modelClass()->getTable() === $table);
    }

    public function getMigratedModels(): array
    {
        $models = array_keys(config('content-migrations.models', []));
        $allModels = [];

        foreach ($models as $model) {
            $allModels[] = $model;

            if (!in_array(Translation::class, class_uses($model), true)) {
                continue;
            }

            $translationClass = app($model)->getTranslationClassName();
            if (class_exists($translationClass)) {
                $allModels[] = $translationClass;
            }
        }

        return array_filter(array_unique($allModels));
    }

    private function extractFieldsFromInsertSql(string $sql): array
    {
        if (preg_match('/insert into "[^"]+"\s*\(([^)]+)\)/i', $sql, $matches)) {
            $fields = explode(',', $matches[1]);
            return array_map(static fn ($field) => mb_trim(mb_trim($field), '"'), $fields);
        }
        return [];
    }

    private function mapBindingsToFields(array $fields, array $bindings): array
    {
        $result = [];
        $rows = array_chunk($bindings, count($fields));
        foreach ($rows as $row) {
            $result[] = array_combine($fields, $row);
        }
        return $result;
    }

    // === Общие вспомогательные методы ===
    private function getModelKey(Model $model, string $modelName): int|string
    {
        $modelClass = get_class($model);
        $primaryKeysConfig = config('content-migrations.primary_keys', []);

        if (isset($primaryKeysConfig[$modelClass])) {
            return $model->{$primaryKeysConfig[$modelClass]};
        }

        if (str_contains($modelName, 'Translation')) {
            $idKeys = preg_grep('/_id$/', array_keys($model->toArray()));

            if (count($idKeys) === 1) {
                return $model->{array_values($idKeys)[0]};
            }

            if (count($idKeys) > 1) {
                $mainModelName = str_replace('Translation', '', $modelName);
                $expectedForeignKey = Str::snake($mainModelName).'_id';

                if (in_array($expectedForeignKey, $idKeys)) {
                    return $model->{$expectedForeignKey};
                }

                usort($idKeys, static fn ($a, $b) => mb_strlen($b) - mb_strlen($a));
                return $model->{$idKeys[0]};
            }
        }

        return $model->id;
    }

    private function getSlugForModel(string $modelClass): ?string
    {
        $config = config('content-migrations.models');
        if (isset($config[$modelClass])) {
            $migrationClass = $config[$modelClass];
            if (is_subclass_of($migrationClass, AbstractMigrate::class)) {
                return $migrationClass::slug();
            }
        }
        return null;
    }

    private function getMainModelClass(string $translationClass): ?string
    {
        $baseName = str_replace('Translation', '', class_basename($translationClass));
        $config = config('content-migrations.models');

        foreach ($config as $modelClass => $migrationClass) {
            $configBaseName = class_basename($modelClass);
            if ($configBaseName === $baseName) {
                return $modelClass;
            }
        }
        return null;
    }

    public function shouldSkipSave(): bool
    {
        if (app()->runningInConsole()) {
            $command = request()->server('argv')[1] ?? null;
            return in_array($command, ['migrate', 'migrate:fresh', 'migrate:rollback', 'migrate:refresh']);
        }
        return false;
    }
}
