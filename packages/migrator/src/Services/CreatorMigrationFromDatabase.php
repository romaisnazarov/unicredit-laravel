<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

use Exception;
use Tech\MainKernel\Repositories\ContentChangeRepository;
use Tech\Various\Content\Models\ContentChange;

final readonly class CreatorMigrationFromDatabase
{
    public function __construct(
        private ContentChangeRepository $contentChangeRepository
    ) {
    }

    public function createMigrations(
        string $migrationName,
        ?int $userId = null,
        string $createOrUpdate = 'create',
        bool $system = false,
        bool $force = false
    ): array {
        try {
            $changes = $this->contentChangeRepository->getUnprocessed($userId, $system, $force);

            if ($changes->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'Нет необработанных изменений для создания миграций'
                ];
            }

            $deletedChanges = $changes->filter(static fn (ContentChange $change) => $change->action === 'deleted');
            $groupedDeleted = $this->groupChanges($deletedChanges);
            $grouped = $this->groupChanges($changes);
            $sortedGrouped = $this->sortByConfigOrder($grouped);

            $createdMigrations = [];

            $creator = new CreatorMigration(
                app('files'),
                $this->getPathMigration()
            );

            $index = 1;
            foreach ($sortedGrouped as $slug => $ids) {
                try {
                    $path = $creator->create(
                        $migrationName,
                        $slug,
                        $this->getPathMigration(),
                        [
                            'params' => $ids,
                            'createOrUpdate' => $createOrUpdate
                        ],
                        mb_str_pad((string)$index, 3, '0', STR_PAD_LEFT).'_',
                        $groupedDeleted[$slug] ?? []
                    );

                    $index++;
                    $createdMigrations[] = $path;
                    $this->contentChangeRepository->markChangesBySlugAsProcessed($slug, $userId);
                } catch (Exception $e) {
                    throw new Exception("Ошибка при создании миграции для '{$slug}': ".$e->getMessage());
                }
            }

            return [
                'success' => true,
                'message' => 'Создано миграций: '.count($createdMigrations),
                'migrations' => $createdMigrations
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Ошибка: '.$e->getMessage()
            ];
        }
    }

    private function groupChanges($changes): array
    {
        $grouped = [];

        foreach ($changes as $change) {
            $slug = $change->slug;
            $id = $change->model_id;

            if (!isset($grouped[$slug])) {
                $grouped[$slug] = [];
            }

            if (!in_array($id, $grouped[$slug])) {
                $grouped[$slug][] = $id;
            }
        }

        return $grouped;
    }

    private function sortByConfigOrder(array $groupedChanges): array
    {
        $configModels = config('content-migrations.models', []);
        $sortedChanges = [];
        foreach ($configModels as $modelClass => $migrationClass) {
            if (is_subclass_of($migrationClass, AbstractMigrate::class)) {
                $slug = $migrationClass::slug();

                if (isset($groupedChanges[$slug])) {
                    $sortedChanges[$slug] = $groupedChanges[$slug];
                    unset($groupedChanges[$slug]);
                }
            }
        }

        return $sortedChanges;
    }

    private function getPathMigration(): string
    {
        return __DIR__.'/../../../migrator/database/migrations';
    }
}
