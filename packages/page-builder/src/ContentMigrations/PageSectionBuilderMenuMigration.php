<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use DB;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\MenuTypePageSectionBuilder;

final class PageSectionBuilderMenuMigration extends AbstractMigrate
{
    public function __construct(
        protected MenuTypePageSectionBuilder $menuTypePageSectionBuilder
    ) {
    }


    public static function slug(): string
    {
        return 'page-section-builder-menu-type';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->menuTypePageSectionBuilder
            ->select([
                'page_section_builder_id',
                'menu_type_id',
                'position'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('page_section_builder_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        if (empty($data['items'])) {
            return false;
        }

        foreach ($data['items'] as $item) {
            DB::table('menu_type_page_section_builder')->updateOrInsert(
                [
                    'page_section_builder_id' => $item['page_section_builder_id'],
                    'position' => $item['position'],
                ],
                [
                    'menu_type_id' => $item['menu_type_id'],
                ]
            );
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
