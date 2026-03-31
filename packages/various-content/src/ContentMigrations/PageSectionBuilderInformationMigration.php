<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\PageSectionBuilderInformation;

final class PageSectionBuilderInformationMigration extends AbstractMigrate
{
    public function __construct(
        protected PageSectionBuilderInformation $model
    ) {
    }


    public static function slug(): string
    {
        return 'page-section-builder-information';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model
            ->select([
                'page_section_builder_id',
                'information_id'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        foreach ($data['items'] as $item) {
            $this->model::query()->updateOrCreate([
                'page_section_builder_id' => $item['page_section_builder_id'],
                'information_id' => $item['information_id']
            ], $item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
