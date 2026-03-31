<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tech\Page\Builder\Model\Contracts\ModelTranslation;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperAttributeValueTranslation
 */
class AttributeValueTranslation extends Model implements ModelTranslation
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'name', 'locale', 'attribute_value_id'
    ];

    public function attributeValue(): BelongsTo
    {
        return $this->belongsTo(AttributeValue::class);
    }
}
