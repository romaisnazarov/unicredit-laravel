<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Benefits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperPageSectionBuilderBenefit
 */
class PageSectionBuilderBenefit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id',
        'benefit_id'
    ];

    public function benefit(): BelongsTo
    {
        return $this->belongsTo(Benefit::class);
    }
}
