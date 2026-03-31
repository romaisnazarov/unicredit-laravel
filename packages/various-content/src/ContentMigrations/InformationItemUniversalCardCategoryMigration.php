<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\InformationItemUniversalCardCategory;

class InformationItemUniversalCardCategoryMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationItemUniversalCardCategory $model,
    ) {
    }

    public static function slug(): string
    {
        return 'information-item-universal-card-category';
    }

    public function createData(?array $params = null): array
    {
        $infoItemProgram = $this->model::query()
            ->select(['information_item_id', 'universal_card_category_id', 'sort', 'template'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        return  [
            'items' => $infoItemProgram->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        foreach ($data['items'] as $item) {
            $this->model::query()->updateOrCreate([
                'information_item_id' => $item['information_item_id'],
                'universal_card_category_id' => $item['universal_card_category_id']
            ], $item);
        }
        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
