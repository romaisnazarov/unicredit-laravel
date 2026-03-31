<?php

declare(strict_types=1);

namespace Tech\History\Services\Events;

use Exception;
use Illuminate\Http\RedirectResponse;
use Log;
use Tech\History\Enums\EventType;
use Tech\History\Jobs\SendEventHistoryJob;
use Tech\History\Model\History;
use Tech\History\Repositories\HistoryRepository;

final class EventHistoryService
{
    public function __construct(private HistoryRepository $repository)
    {
    }

    /**
     * @phpstan-param callable(): (null|RedirectResponse)|callable(callable $cancel): (null|RedirectResponse) $someDo
     */
    public function send(Event $event, callable $someDo): RedirectResponse|null
    {
        $isCancel = false;
        $cancel = static function () use (&$isCancel): void {
            $isCancel = true;
        };

        $someDoWithOptionalCancel = static function ($cancel) use ($someDo, $event) {
            if ($event->getType() === EventType::DELETE) {
                return $someDo($cancel);
            }

            return $someDo();
        };

        //todo: create event will never be saved
        if ($event->getModelId() === null || $event->getType() === EventType::CREATE) {
            return $someDoWithOptionalCancel($cancel);
        }

        $record = $event->getContractRepository()->findRecordById($event->getModelId());

        if ($record === null || $isCancel) {
            return $someDoWithOptionalCancel($cancel);
        }

        $event->setData($record);

        SendEventHistoryJob::dispatch($event)->afterResponse();

        return $someDoWithOptionalCancel($cancel);
    }

    public function save(Event $event): bool
    {
        try {
            $hash = $this->calculateHash($event->getData());

            if ($event->getModelId() === null) {
                return false;//todo: maybe need use throw?
            }

            $record = $event->getContractRepository()->findRecordById($event->getModelId());

            if ($record === null) {
                return false;//todo: maybe need use throw?
            }

            $newHash = $event->getType() === EventType::UPDATE ? $this->calculateHash($record) : null;

            if ($hash === $newHash) {
                return false;//todo: maybe need use throw?
            }

            $history = app(History::class);

            $data = [
                'locale' => $event->getLocale(),
                'hash' => $hash,
                'type' => $event->getType(),
                'historyable_type' => $event->getContractRepository()->getEntityName(),
                'historyable_id' => $event->getModelId(),
                'data' => $event->getData(),
                'user_id' => $event->getUserId(),
            ];

            $this->repository->save($history, $data);
        } catch (Exception $exception) {
            Log::error('History event save error: '.$exception->getMessage(), ['exception' => $exception]);
            return false;
        }

        return true;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function calculateHash(array $data): string
    {
        return md5(serialize($data));
    }
}
