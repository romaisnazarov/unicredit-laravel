<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Programs;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperProgramCategories
 */

final class ProgramCategories extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<ProgramCategoriesTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
    ];
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
