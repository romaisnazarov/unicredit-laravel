<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperSettingTranslation
 */
final class SettingTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = ['locale', 'value', 'setting_id'];

    protected $casts = [
        'value' => 'array'
    ];

    /**
     * @return BelongsTo<Setting, $this>
     */
    public function setting(): BelongsTo
    {
        return $this->belongsTo(Setting::class);
    }
}
