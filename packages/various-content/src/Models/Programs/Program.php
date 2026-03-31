<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Programs;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperProgram
 */
final class Program extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;

    /** @use Translation<ProgramTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'active',
        'sort',
        'program_category_id',
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];

    protected $allowedSorts = [
        'program_category_id',
        'active',
    ];

    public function getFullTitleAttribute(): string
    {
        if (!$this->relationLoaded('translation_or_default')) {
            $this->load('translation_or_default');
        }

        if (empty($this->translation_or_default?->title)) {
            return $this->id;
        }

        return sprintf('%s (%s)', $this->translation_or_default->title, $this->id);
    }

    public function scopeTod(Builder $query)
    {
        return $query->with('tod');
    }

    public function category(): HasOne
    {
        return $this->hasOne(ProgramCategories::class, 'id', 'program_category_id');
    }
}
