<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Exchange\Rates\Model\CurrencyRate;
use DB;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\FilterInterface;

final class CurrencyRateRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'currency_rate';

    public function __construct(
        private readonly CurrencyRate $model
    ) {
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->filters()
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    public function getByExternalId(string $externalId): ?CurrencyRate
    {
        return $this->model::query()
            ->where('external_id', $externalId)
            ->first();
    }

    public function getByExternalIds(array $externalIds): Collection
    {
        return $this->model::query()
            ->select([
                'id',
                'external_id',
                'currency_debit',
                'currency_credit',
                'unit',
                'rate_type',
                'buy_rate',
                'sell_rate',
                'date_from',
                'date_to'
            ])
            ->whereIn('external_id', $externalIds)
            ->get();
    }

    public function multiInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function update(CurrencyRate $model, array $data): bool
    {
        return $model->update($data);
    }

    public function getLastRatesByFilter(FilterInterface $filter): Collection
    {
        return $this->model::query()
            ->where('active', true)
            ->select(
                DB::raw('
                    distinct on (currency_debit, currency_credit, rate_type)
                    currency_debit,
                    currency_credit,
                    unit,
                    buy_rate,
                    sell_rate,
                    rate_type,
                    date_from,
                    date_to
                ')
            )
            ->entityFilter($filter)
            ->orderByRaw('currency_debit, currency_credit, rate_type, date_to desc')
            ->get();
    }

    public function getCurrencyRatesGroup(): Collection
    {
        return $this->model::query()
            ->where('active', true)
            ->select(
                DB::raw(
                    'currency_debit,
                    currency_credit,
                    rate_type'
                )
            )->orderByRaw('currency_debit, currency_credit, rate_type')
            ->get();
    }

    public function getCurrencyRateTypeGroup(): Collection
    {
        return $this->model::query()->select('rate_type')->groupBy('rate_type')->get();
    }

    public function getForChart(
        string $type,
        string $currencyDebit,
        string $currencyCredit,
        string $dateFrom,
        string $dateTo
    ): Collection {
        return $this->model::query()
            ->distinct('date_to')
            ->selectRaw('currency_debit, currency_credit, buy_rate, sell_rate, DATE(date_to) as date')
            ->where('rate_type', $type)
            ->where('currency_debit', $currencyDebit)
            ->where('currency_credit', $currencyCredit)
            ->whereDate('date_from', '>=', $dateFrom)
            ->whereDate('date_to', '<=', $dateTo)
            ->orderByRaw('date_to desc')
            ->get();
    }

    public function delete(string|CurrencyRate $item): mixed
    {
        if ($item instanceof CurrencyRate) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select([
                'external_id',
                'currency_debit',
                'currency_credit',
                'rate_type',
                'unit',
                'buy_rate',
                'sell_rate',
                'date_from',
                'date_to',
                'updated_at',
                'created_at'
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getLatestDateTime(): ?string
    {
        return $this->model::max('date_from');
    }
}
