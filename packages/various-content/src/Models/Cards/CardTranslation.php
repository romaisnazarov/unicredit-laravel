<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Cards;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperCardTranslation
 */
final class CardTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'card_id',
        'locale',
    ];
}
