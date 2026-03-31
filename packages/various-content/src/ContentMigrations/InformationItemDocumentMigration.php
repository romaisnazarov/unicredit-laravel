<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\InformationItemDocument;

class InformationItemDocumentMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationItemDocument $model,
    ) {
    }

    public static function slug(): string
    {
        return 'information-item-document';
    }

    public function createData(?array $params = null): array
    {
        $category = $this->model::query()
            ->select(['information_item_id', 'document_id', 'sort'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        return  [
            'items' => $category->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        foreach ($data['items'] as $item) {
            $this->model::query()->updateOrCreate([
                'information_item_id' => $item['information_item_id'],
                'document_id' => $item['document_id']
            ], $item);
        }
        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
