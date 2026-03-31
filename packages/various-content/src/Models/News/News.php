<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\News;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Scout\Searchable;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;
use Override;
use Tech\MainKernel\Traits\EntityFilterable;
use Tech\MainKernel\Traits\Slugable;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;
use Tech\Various\Content\Dto\SearchDocumentDto;
use Tech\Various\Content\Enums\SearchType;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Presenters\NewsPresenter;

/**
 * @mixin IdeHelperNews
 */
final class News extends SearchModel
{
    use AsSource;
    use Attachable;
    use EntityFilterable;
    use Filterable;
    use HasUuids;
    use Searchable;
    use Slugable;
    /** @use Translation<NewsTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
        'slug',
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(NewsTag::class, 'news_tag');
    }

    public function newsSearchData(): array
    {
        $this->loadMissing(['tod', 'tags']);

        return [
            'id' => $this->id,
            'title' => $this->tod?->title,
            'active' => $this->active,
            'date' => $this->tod?->date ?? Carbon::parse($this->updated_at),
            'tag_ids' => $this->tags?->pluck('id')->toArray(),
            'short_description' => $this->tod?->short_description ?? ''
        ];
    }

    public static function searchIndex(): string
    {
        return 'news_global_index';
    }

    public function searchType(): SearchType
    {
        return SearchType::NEWS;
    }

    public function getLink(): string
    {
        return route('news.detail', ['slug' => $this->slug]);
    }

    public function getTitle(): ?string
    {
        $this->loadMissing(['tod']);

        return $this->tod?->title;
    }

    public function searchData(): SearchDocumentDto
    {
        $this->loadMissing(['tod']);
        $date = $this->tod?->date?->format('Y-m-d')
            ?? $this->updated_at?->format('Y-m-d')
            ?? now()->format('Y-m-d');

        return new SearchDocumentDto(
            id: $this->id,
            title: $this->tod?->title ?? '',
            active: $this->active,
            model: self::class,
            type: $this->searchType()->value,
            date: $date,
            content: $this->tod?->short_description ?? ''
        );
    }

    public function isReadyForSearch(): bool
    {
        return $this->exists &&
            !empty($this->getTitle()) &&
            !empty($this->getLink());
    }

    #[Override]public function scopeWithSearchAdditionalRelations(Builder $query): Builder
    {
        return $query->with(['tod']);
    }

    #[Override]public function searchResultAdditionalData(): array
    {
        return [
            'description' => $this->loadMissing(['tod'])->tod?->short_description,
        ];
    }

    public function seoSetting(): MorphOne
    {
        return $this->morphOne(SeoSetting::class, 'model');
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing(['tod']);

        return [
            'id' => $this->id,
            'title' => $this->tod?->title,
            'short_description' => $this->tod?->short_description,
            'slug' => $this->slug,
            'active' => $this->active,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->exists && $this->active;
    }

    public function presenter(): NewsPresenter
    {
        return new NewsPresenter($this);
    }
}
