<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Atm\Office\Model\LocationScheduleLabelTranslation;
use Tech\Migrator\Services\BaseMigration;

class LocationScheduleLabelMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(
            app(LocationScheduleLabel::class),
            app(LocationScheduleLabelTranslation::class),
            'location_schedule_label_id',
        );
    }

    public static function slug(): string
    {
        return 'location_schedule_label';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(static fn (LocationScheduleLabelTranslation $translation) => $translation->only(['name', 'location_schedule_label_id', 'locale']));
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
