<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Model;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\EntityFilterable;

/**
 * @mixin IdeHelperCurrencyRate
 */
final class CurrencyRate extends Model
{
    use AsSource;
    use EntityFilterable;
    use Filterable;
    use Sortable;

    protected $fillable = [
        'external_id',
        'currency_debit',
        'currency_credit',
        'rate_type',
        'unit',
        'buy_rate',
        'sell_rate',
        'branches',
        'date_from',
        'date_to',
        'active'
    ];

    protected $casts = [
        'unit' => 'int'
    ];

    protected $allowedSorts = [
        'currency_debit',
        'currency_credit',
        'rate_type',
        'active',
    ];
}
