<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;

final class PageSectionBuilderBannerMigration extends AbstractMigrate
{
    public function __construct(
        protected PageSectionBuilderBanner $sectionBuilderBanner
    ) {
    }

    public static function slug(): string
    {
        return 'page-section-builder-banner';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->sectionBuilderBanner
            ->select([
                'page_section_builder_id',
                'banner_id',
                'sort',
                'template',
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
            $this->sectionBuilderBanner::query()->updateOrCreate([
                'page_section_builder_id' => $item['page_section_builder_id'],
                'banner_id' => $item['banner_id']
            ], $item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
