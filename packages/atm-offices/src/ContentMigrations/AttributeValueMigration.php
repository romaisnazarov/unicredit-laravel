<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Model\AttributeValueTranslation;
use Tech\Migrator\Services\BaseMigration;

class AttributeValueMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'name', 'attribute_value_id', 'locale'
    ];
    public function __construct()
    {
        $foreignKey = 'attribute_value_id';
        parent::__construct(app(AttributeValue::class), app(AttributeValueTranslation::class), $foreignKey);
    }

    public static function slug(): string
    {
        return 'attribute_value';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(fn (AttributeValueTranslation $translation) => $translation->only($this->fieldsTranslation));
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->translationModel::query()
            ->when(!empty($params['params']), fn ($q) => $q->whereIn($this->foreignKey, $params['params']))
            ->get();

        return [
            'items' => $this->changeEntityData($items ?? collect())->toArray(),
            'translations' => $this->changeEntityTranslationData($translations)->toArray()
        ];
    }
}
