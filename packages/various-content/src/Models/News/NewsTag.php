<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\News;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Various\Content\Enums\News\NewsTagColorEnum;

/**
 * @mixin IdeHelperNewsTag
 */
final class NewsTag extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<NewsTagTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
        'color',
    ];

    public function news(): BelongsToMany
    {
        return $this->belongsToMany(News::class, 'news_tag');
    }

    public function title(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->todRelationNotLoaded()) {
                    $this->load('tod');
                }

                return $this->tod?->title ? mb_strtoupper($this->tod->title) : '';
            },
        );
    }

    public function getColor(): ?NewsTagColorEnum
    {
        return $this->color !== null ? NewsTagColorEnum::tryFrom($this->color) : null;
    }

    public function getIcon(): ?string
    {
        if ($this->todRelationNotLoaded()) {
            $this->load('tod');
        }
        return $this->tod?->icon;
    }

    private function todRelationNotLoaded(): bool
    {
        return $this->exists && !$this->relationLoaded('tod');
    }
}
