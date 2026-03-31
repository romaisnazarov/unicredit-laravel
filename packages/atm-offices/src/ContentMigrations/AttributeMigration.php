<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Model\AttributeTranslation;
use Tech\Migrator\Services\BaseMigration;

class AttributeMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'name', 'attribute_id', 'locale'
    ];
    public function __construct()
    {
        $foreignKey = 'attribute_id';
        parent::__construct(app(Attribute::class), app(AttributeTranslation::class), $foreignKey);
    }

    public static function slug(): string
    {
        return 'attribute';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(fn (AttributeTranslation $translation) => $translation->only($this->fieldsTranslation));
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
            ->when(!empty($params['params']), fn ($q) => $q->whereIn($this->foreignKey, $params['params']))
            ->get();

        return [
            'items' => $this->changeEntityData($items ?? collect())->toArray(),
            'translations' => $this->changeEntityTranslationData($translations)->toArray()
        ];
    }
}
