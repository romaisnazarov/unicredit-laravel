<?php

declare(strict_types=1);

namespace Tech\History\Repositories\Contracts;

interface FireHistoryContract
{
    public function getEntityName(): string;

    /**
     * @return array<string, mixed>|null
     */
    public function findRecordById(string $id): ?array;
}
