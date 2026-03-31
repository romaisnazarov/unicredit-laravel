<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Programs\PageSectionBuilderProgramCategory;

final class PageSectionBuilderProgramCategoryMigration extends AbstractMigrate
{
    public function __construct(
        protected PageSectionBuilderProgramCategory $item
    ) {
    }


    public static function slug(): string
    {
        return 'page-section-builder-program-category';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->item
            ->select([
                'section_builder_id',
                'program_category_id'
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
            $this->item::query()->updateOrCreate([
                'section_builder_id' => $item['section_builder_id'],
                'program_category_id' => $item['program_category_id']
            ], $item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
