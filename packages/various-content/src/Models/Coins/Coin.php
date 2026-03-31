<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Coins;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperCoin
 */
class Coin extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<CoinTranslation> */
    use Translation;

    protected $fillable = [
        'id', 'active', 'sort'
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort' => 'integer'
    ];
}
