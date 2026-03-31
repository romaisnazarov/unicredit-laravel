<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Coins;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Repositories\Coins\CoinRepository;

class CoinService
{
    public function __construct(
        protected CoinRepository $repository,
    ) {
    }

    public function get(): Collection
    {
        return $this->repository->get();
    }

    public function modalInfo(string $id): ?Coin
    {
        return $this->repository->findModal($id);
    }
}
