<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Filters;

use Illuminate\Database\Eloquent\Builder;
use Tech\MainKernel\Filters\AbstractFilter;

class CurrencyRateIndexFilter extends AbstractFilter
{
    public const string CURRENCY = 'currency';
    public const string TYPE = 'type';

    public const string DATE = 'date';
    protected function getCallbacks(): array
    {
        return [
            self::CURRENCY => [$this, self::CURRENCY],
            self::TYPE => [$this, self::TYPE],
            self::DATE => [$this, self::DATE]
        ];
    }

    public function type(Builder $builder, string $value): void
    {
        if (empty(mb_trim($value))) {
            return;
        }

        $builder->where('rate_type', $value);
    }

    public function date(Builder $builder, string $value): void
    {
        $builder->where(static function (Builder $builder) use ($value): void {
            $builder->whereDate('date_from', '<=', $value);
            $builder->whereDate('date_to', '>=', $value);
        });
    }

    public function currency(Builder $builder, string $value): void
    {
        if (empty(mb_trim($value))) {
            return;
        }

        $builder->where(static function (Builder $query) use ($value): void {
            $query->where('currency_debit', 'ILIKE', "%{$value}%")
                ->orWhere('currency_credit', 'ILIKE', "%{$value}%");
        });
    }
}
