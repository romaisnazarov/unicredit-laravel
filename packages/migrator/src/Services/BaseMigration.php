<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseMigration extends AbstractMigrate
{
    public function __construct(
        protected Model $model,
        protected ?Model $translationModel,
        protected ?string $foreignKey
    ) {
    }

    abstract public static function slug(): string;

    protected function changeEntityData(Collection $data): Collection
    {
        return $data;
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data;
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        if ($this->translationModel === null) {
            return [
                'items' => $this->changeEntityData($items ?? collect())->toArray(),
                'translations' => []
            ];
        }
        $translations = $this->translationModel::query()
            ->with(['attachments'])
            ->when(!empty($params['params']), fn ($q) => $q->whereIn($this->foreignKey, $params['params']))
            ->get();

        $attachments = $translations->map(fn (Model $translation) => $translation->attachments->map(fn ($attachment) => new Attachment(
            sprintf('%s%s.%s', $attachment->path, $attachment->name, $attachment->extension),
            implode('|', ['translation', $translation->locale, $translation->{$this->foreignKey}]),
            $attachment->original_name,
            $attachment->group
        )));

        $attachments->flatten(1)->each(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $this->changeEntityData($items ?? collect())->toArray(),
            'translations' => $this->changeEntityTranslationData($translations)->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        $data = $this->preUp($data);

        if (empty($data)) {
            return false;
        }

        $items = collect($data['items']);

        $attachments = collect($this->saveAttachments($data['attachments'] ?? []))->groupBy('key')->map->pluck('id');

        $existingIds = $this->model::query()->whereIn('id', $items->pluck('id'))->pluck('id')->toArray();

        $items->whereNotIn('id', $existingIds)->each(fn ($item) => $this->model::create($item));
        $items->whereIn('id', $existingIds)->each(fn ($item) => $this->model::where('id', $item['id'])->update($item));

        if ($this->translationModel === null) {
            return true;
        }

        $translations = collect($data['translations']);
        $translations->each(function ($item) use ($attachments): void {
            $model = $this->translationModel::updateOrCreate([
                'locale' => $item['locale'],
                $this->foreignKey => $item[$this->foreignKey],
            ], $item);

            $key = implode('|', ['translation', $model->locale, $model->{$this->foreignKey}]);
            $this->syncAttachments($model, $key, $attachments);
        });

        return true;
    }

    protected function preUp(?array $data = null): ?array
    {
        return $data;
    }

    protected function syncAttachments(Model $model, string $key, Collection $attachments): void
    {
        if ($attachments->has($key)) {
            $model->attachments()->sync($attachments->get($key));
        }
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
