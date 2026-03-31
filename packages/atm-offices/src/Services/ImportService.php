<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Repositories\ImportRepository;
use Throwable;

class ImportService
{
    public function __construct(
        protected ImportRepository $repository
    ) {
    }

    public function createHandler(string $name, int $type): ?Import
    {
        $model = new Import([
            'name' => $name,
            'type' => $type,
            'request' => [],
            'mapping' => []
        ]);

        return $this->repository->save($model) ? $model : null;
    }

    public function saveHandler(Import $import, array $mapping = [], array $request = []): bool
    {
        $import->setAttribute('mapping', $mapping);
        $import->setAttribute('request', $request);

        return $this->repository->save($import);
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->repository->platformPagination();
    }

    /**
     * @throws Throwable
     */
    public function addMappingKeys(string $id, array $keys, $mappingKey = 'fields'): void
    {
        DB::transaction(function () use ($mappingKey, $id, $keys): void {
            $el = $this->repository->findWithLock($id, ['id', 'mapping']);
            $previousMapping = $el->mapping[$mappingKey] ?? [];
            $previousKeys = array_map(static fn ($f) => $f['path'], $previousMapping);
            $saveKeys = array_diff($keys, $previousKeys);

            foreach ($saveKeys as $key) {
                $previousMapping[] = [
                    'path' => $key,
                    'attribute_values' => []
                ];
            }

            $mapping = $el->mapping;

            $mapping[$mappingKey] = $previousMapping;

            $el->setAttribute('mapping', $mapping);

            $this->repository->save($el);
        });
    }
}
