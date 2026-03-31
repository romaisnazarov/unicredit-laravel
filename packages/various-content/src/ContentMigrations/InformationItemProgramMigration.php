<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\InformationItemProgram;

class InformationItemProgramMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationItemProgram $model,
    ) {
    }

    public static function slug(): string
    {
        return 'information-item-program';
    }

    public function createData(?array $params = null): array
    {
        $infoItemProgram = $this->model::query()
            ->select(['information_item_id', 'program_id', 'sort', 'template'])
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
                'program_id' => $item['program_id']
            ], $item);
        }
        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
