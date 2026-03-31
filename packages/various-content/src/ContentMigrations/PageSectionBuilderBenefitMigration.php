<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Benefits\PageSectionBuilderBenefit;

final class PageSectionBuilderBenefitMigration extends AbstractMigrate
{
    public function __construct(
        protected PageSectionBuilderBenefit $item
    ) {
    }


    public static function slug(): string
    {
        return 'page-section-builder-benefit';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->item
            ->select([
                'page_section_builder_id',
                'benefit_id'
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
                'page_section_builder_id' => $item['page_section_builder_id'],
                'benefit_id' => $item['benefit_id']
            ], $item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
