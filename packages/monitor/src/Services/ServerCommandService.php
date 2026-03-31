<?php

declare(strict_types=1);

namespace Tech\Monitor\Services;

use Illuminate\Cache\TaggableStore;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Database\Connection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Process;
use Tech\Monitor\Enums\ServerCommandEnum;
use Tech\Monitor\Enums\ServerCommandStatusEnum;
use Tech\Monitor\Model\ServerCommand;
use Tech\Monitor\Repositories\ServerCommandRepository;
use Throwable;

final readonly class ServerCommandService
{
    public function __construct(
        private ServerCommandRepository $repository,
        private Connection              $connection,
        private Repository              $cache
    ) {
    }

    public function checkQueueCommandFromPlatform(array $data): ?array
    {
        $command = ServerCommandEnum::tryFrom((int)$data['slug']);
        $res = $this->repository->getWaitingCommand($command, $data['dc']);
        if ($res->count() > 0) {
            return $res->toArray();
        }
        return null;
    }

    /**
     * @throws Throwable
     */
    public function createFromPlatform(array $data): bool
    {
        $itemsToInsert = [];
        $command = ServerCommandEnum::tryFrom((int)$data['slug']);
        foreach ($data['dc'] as $dc) {
            $itemsToInsert[] = [
                'dc' => $dc,
                'name' => $command->name(),
                'slug' => $command->value,
                'status' => ServerCommandStatusEnum::PENDING->value,
                'updated_at' => now(),
                'created_at' => now()
            ];
        }
        return $this->connection->transaction(fn () => $this->repository->multiInsert($itemsToInsert));
    }

    /**
     * @throws Throwable
     */
    public function executeByDc(string $dc): Collection
    {
        return $this->connection->transaction(function () use ($dc) {
            $res = $this->repository->getWaitingCommandByDc($dc);
            if ($res->isEmpty()) {
                return collect();
            }

            $execRes = $res->map(function (ServerCommand $serverCommand) {
                $commandKey = sprintf('command_%s', $serverCommand->getKey());
                if ($this->hasCommandLock($commandKey)) {
                    $this->connection->rollBack();
                    return collect();
                }

                $this->putCommandLock($commandKey);

                $upd = $this->execProcessServerCommand($serverCommand);
                $this->forgetCommandLock($commandKey);
                return $upd;
            });

            $this->repository->deleteOnlyLast($dc);

            return $execRes;
        }, 2);
    }

    private function execProcessServerCommand(ServerCommand $serverCommand): Collection
    {
        $command = ServerCommandEnum::tryFrom((int)$serverCommand['slug']);
        $execRes = Process::run($command->rawCommand());

        $upd = collect([
            'output' => $execRes->output(),
            'executed_at' => now(),
        ]);

        if ($execRes->successful()) {
            $upd['status'] = ServerCommandStatusEnum::EXECUTED->value;

            $this->repository->update($serverCommand->getKey(), $upd->toArray());

            return $upd;
        }

        $upd['status'] = ServerCommandStatusEnum::FAILED->value;
        $this->repository->update($serverCommand->getKey(), $upd->toArray());

        return $upd;
    }

    private function hasCommandLock(string $key): bool
    {
        $tags = $this->defaultTags();

        if ($this->supportsTags() && !empty($tags)) {
            return $this->cache->tags($tags)->has($key);
        }

        return $this->cache->has($key);
    }

    private function putCommandLock(string $key): void
    {
        $tags = $this->defaultTags();

        if ($this->supportsTags() && !empty($tags)) {
            $this->cache->tags($tags)->set($key, true);
            return;
        }

        $this->cache->set($key, true);
    }

    private function forgetCommandLock(string $key): void
    {
        $tags = $this->defaultTags();

        if ($this->supportsTags() && !empty($tags)) {
            $this->cache->tags($tags)->forget($key);
            return;
        }

        $this->cache->forget($key);
    }

    private function supportsTags(): bool
    {
        return $this->cache->getStore() instanceof TaggableStore;
    }

    /**
     * @return string[]
     */
    private function defaultTags(): array
    {
        return array_values(array_filter([config('cache.custom_tag')]));
    }
}
