<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Platform;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Log;
use Throwable;

final readonly class ModelSaver
{
    public function prepareData(
        Collection $data,
        array $mainRelations = [],
        array $translationRelations = [],
    ): array {
        $result = [];

        $translationData = collect($data->pull('translation'));

        $result['main']['sync'] = collect($mainRelations)
            ->mapWithKeys(static fn (string $relation) => [$relation => $data->get($relation, [])])
            ->toArray();
        $result['translation']['sync'] = collect($translationRelations)
            ->mapWithKeys(static fn (string $relation) => [$relation => $translationData->get($relation, [])])
            ->toArray();

        $result['main']['fill'] = $data->except($mainRelations)->toArray();
        $result['translation']['fill'] = $translationData->except($translationRelations)->toArray();

        return $result;
    }

    /**
     * @template TModel of Model
     * @template TModelTranslation of Model
     *
     * @param TModel $model
     *
     * @phpstan-param callable(TModel, array<string, array<int, string>>, TModelTranslation, array<string, array<int, string>>): void $syncClosure
     *
     * @return TModel
     *
     * @throws Throwable
     */
    public function saveFromPlatform(
        Model $model,
        array $dataForSave = [],
        ?callable $syncCallback = null,
        int $transactionAttemptsCount = 2
    ): Model {
        $callback = static function () use ($model, $dataForSave, $syncCallback) {
            $model->fill($dataForSave['main']['fill'])->save();
            if (empty($dataForSave['translation'])) {
                if ($syncCallback !== null) {
                    $syncCallback($model, $dataForSave['main']['sync']);
                }

                return $model;
            }

            $model->loadMissing('translation');

            $translationModel = $model->translation;
            if ($translationModel !== null) {
                $translationModel->fill($dataForSave['translation']['fill'])->save();
            } else {
                $translationModel = $model->translation()->create($dataForSave['translation']['fill']);
            }

            if ($syncCallback !== null) {
                $syncCallback($model, $dataForSave['main']['sync'], $translationModel, $dataForSave['translation']['sync']);
            }

            $model->save();
            return $model;
        };
        try {
            return DB::transaction($callback, $transactionAttemptsCount);
        } catch (Throwable $e) {
            Log::error('Save error: '.$e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    /**
     * Use if u relations simple and only sync
     */
    public function makeSyncClosure(): Closure
    {
        return static function (
            Model $model,
            array $syncData,
            Model $translationModel,
            array $translationSyncData
        ): void {
            static::sync($model, $syncData);
            static::sync($translationModel, $translationSyncData);
        };
    }

    private static function sync(Model $model, array $syncData): void
    {
        foreach ($syncData as $relationMethod => $value) {
            $model->$relationMethod()->sync($value ?? []);
        }
    }
}
