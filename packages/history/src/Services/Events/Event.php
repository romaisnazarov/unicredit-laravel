<?php

declare(strict_types=1);

namespace Tech\History\Services\Events;

use Tech\History\Enums\EventType;
use Tech\History\Repositories\Contracts\FireHistoryContract;

abstract class Event
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        protected string $locale,
        protected EventType $type,
        protected FireHistoryContract $contractRepository,
        protected ?string $modelId,
        protected int $userId,
        protected array $data = []
    ) {
    }

    public function getContractRepository(): FireHistoryContract
    {
        return $this->contractRepository;
    }

    public function getType(): EventType
    {
        return $this->type;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getModelId(): ?string
    {
        return $this->modelId;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function setData(array $data): void
    {
        $this->data = $data;
    }
}
