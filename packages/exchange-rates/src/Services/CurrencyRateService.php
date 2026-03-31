<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services;

use Carbon\Carbon;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Collection;
use Tech\Exchange\Rates\Filters\CurrencyRateIndexFilter;
use Tech\Exchange\Rates\Repositories\CurrencyRateRepository;
use Tech\MainKernel\Traits\Cachable;

final readonly class CurrencyRateService
{
    use Cachable;

    public const string CACHE_KEY = 'currency_rates';

    public const array HASH_FIELDS = [
        'currency_debit',
        'currency_credit',
        'rate_type',
        'buy_rate',
        'sell_rate',
        'date_from',
        'date_to'
    ];

    public function __construct(
        private CurrencyRateRepository $repository
    ) {
    }

    public function createOrUpdate(array $items): array
    {
        $countUpdate = 0;
        $forInsert = [];

        $externalIds = array_column($items, 'external_id');
        $itemsFromDb = $this->repository->getByExternalIds($externalIds)->keyBy('external_id');

        $normalizeRates = static fn ($rate) => number_format((float)$rate, 4);
        $now = now()->format('Y-m-d H:i:s');

        foreach ($items as $item) {
            $item['buy_rate'] = $normalizeRates($item['buy_rate']);
            $item['sell_rate'] = $normalizeRates($item['sell_rate']);

            $extId = $item['external_id'];
            $dbItem = $itemsFromDb->get($extId);

            if (!$itemsFromDb->has($extId)) {
                $forInsert[] = array_merge($item, [
                    'updated_at' => $now,
                    'created_at' => $now
                ]);

                continue;
            }

            $itemForHashFromApi = collect($item)->only(self::HASH_FIELDS);
            $itemForHashFromDb = $dbItem->only(self::HASH_FIELDS);

            $itemForHashFromDb['buy_rate'] = $normalizeRates($itemForHashFromDb['buy_rate']);
            $itemForHashFromDb['sell_rate'] = $normalizeRates($itemForHashFromDb['sell_rate']);

            $apiHash = md5(serialize($itemForHashFromApi));
            $dbHash = md5(serialize($itemForHashFromDb));

            if ($apiHash === $dbHash) {
                continue;
            }

            if ($this->repository->update($dbItem, $item)) {
                $countUpdate++;
            }
        }


        if (empty($forInsert)) {
            return [
                'count_insert' => 0,
                'count_update' => $countUpdate
            ];
        }

        $resInsert = $this->repository->multiInsert($forInsert);
        if ($resInsert) {
            return [
                'count_insert' => count($forInsert),
                'count_update' => $countUpdate
            ];
        }

        return [
            'count_insert' => 0,
            'count_update' => $countUpdate
        ];
    }

    /**
     * @throws BindingResolutionException
     */
    public function getLastRatesByFilter(array $data): array
    {
        $this->checkTodayAndDeleteDateParam($data);

        $filter = app()->make(CurrencyRateIndexFilter::class, [
            'queryParams' => $data
        ]);

        return $this->repository->getLastRatesByFilter($filter)->toArray();
    }

    private function checkTodayAndDeleteDateParam(array &$data): void
    {
        $date = $data['date'] ?? null;
        if (!empty($date) && Carbon::parse($date)->isToday()) {
            unset($data['date']);
        }
    }

    /**
     * @throws BindingResolutionException
     */
    public function getLastRatesByType(?string $type = null): Collection
    {
        $filter = app()->make(CurrencyRateIndexFilter::class, [
            'queryParams' => [
                CurrencyRateIndexFilter::TYPE => $type
            ]
        ]);

        return $this->repository->getLastRatesByFilter($filter);
    }

    public function getCurrencyGroups(): Collection
    {
        return $this->repository->getCurrencyRatesGroup();
    }

    public function getCurrencyRateTypeGroup(): Collection
    {
        return $this->repository->getCurrencyRateTypeGroup();
    }

    public function toChart(
        string $type,
        string $currencyDebit,
        string $currencyCredit,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        [$dateFrom, $dateTo] = $this->prepareInputDate($dateFrom, $dateTo);

        return $this->repository->getForChart(
            $type,
            $currencyDebit,
            $currencyCredit,
            $dateFrom,
            $dateTo
        )->toArray();
    }

    public function prepareInputDate(?string $rawDateFrom, ?string $rawDateTo): array
    {
        $now = now();

        if (empty($rawDateFrom) && empty($rawDateTo)) {
            $dateTo = $now->copy();
            $dateFrom = $now->copy()->subMonth();
        } elseif (empty($rawDateFrom)) {
            $dateTo = Carbon::parse($rawDateTo);
            $dateFrom = $dateTo->copy()->subMonth();
        } elseif (empty($rawDateTo)) {
            $dateFrom = Carbon::parse($rawDateFrom);
            $dateTo = $dateFrom->copy()->addMonth();
        } else {
            $dateFrom = Carbon::parse($rawDateFrom);
            $dateTo = Carbon::parse($rawDateTo);
        }

        if ($dateFrom->gt($dateTo)) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        return [
            $dateFrom->toDateString(),
            $dateTo->toDateString()
        ];
    }

    public function formattedActualDateTime(): ?string
    {
        $dateFrom = $this->repository->getLatestDateTime();

        return $dateFrom
            ? Carbon::parse($dateFrom)->format('d.m.Y - H:i')
            : null;
    }
}
