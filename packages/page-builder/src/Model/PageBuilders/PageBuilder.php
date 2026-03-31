<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Scout\Searchable;
use My\Module\Nestedset\NodeTrait;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\WhereDateStartEnd;
use Orchid\Screen\AsSource;
use Override;
use Schema;
use Tech\MainKernel\Jobs\Search\SearchDeleteJob;
use Tech\MainKernel\Jobs\Sitemap\UpdateSitemapFileJob;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Enums\TechnicalPage;
use Tech\Page\Builder\Model\PublishSchedule\PublishSchedule;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType;
use Tech\Page\Builder\Presenters\PageBuilderPresenter;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Dto\SearchDocumentDto;
use Tech\Various\Content\Enums\SearchType;
use Tech\Various\Content\Models\SearchModel;

/**
 * @mixin IdeHelperPageBuilder
 */
final class PageBuilder extends SearchModel
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    use NodeTrait;
    use Searchable;
    /** @use Translation<PageBuilderTranslation> */
    use Translation;

    public ?string $translationForeignKey = 'page_builder_id';

    protected $fillable = [
        'id',
        'sort',
        'active',
        'url_pattern',
        'parent_id',
        'site_section_type_id',
        'search_index',
        'route_name',
        'is_draft_version',
        'copy_id',
        'hide_through',
        'hide_navigation',
        'hide_from_search',
        'version_data',
        '_lft',
        '_rgt',
    ];

    protected $casts = [
        'active' => 'boolean',
        'is_draft_version' => 'boolean',
        'hide_through' => 'array',
        'hide_navigation' => 'boolean',
        'hide_from_search' => 'boolean',
        'version_data' => 'array',
    ];

    protected array $allowedFilters = [
        'updated_at' => WhereDateStartEnd::class,
    ];

    protected array $allowedSorts = [
        'updated_at',
        'created_at',
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    /**
     * Мягкое удаление
     * Переопределяем явно значение, исправляем конфликт в trait NodeTrait|Searchable
     */
    public static function usesSoftDelete(): bool
    {
        return false;
    }

    protected static function booted(): void
    {
        static::creating(static function (self $product): void {
            if (
                Schema::hasColumn($product->getTable(), 'route_name') &&
                $product->getAttribute('route_name') === null
            ) {
                $product->setAttribute('route_name', $product->getAttribute('id'));
            }
        });

        static::created(static function (self $product): void {
            if ($product->active === true && !self::shouldSkipSave() && $product->is_draft_version === false) {
                dispatch(new UpdateSitemapFileJob())->afterCommit();
            }
        });

        static::updated(static function (self $product): void {
            if ($product->isDirty('active') && !self::shouldSkipSave() && $product->is_draft_version === false) {
                dispatch(new UpdateSitemapFileJob())->afterCommit();
            }
        });

        static::saved(static function (self $model): void {
            $model->skipSearchIndex = $shouldSkip = $model->is_draft_version
                || $model->hide_navigation
                || $model->hide_from_search;

            if ($shouldSkip && !$model->is_draft_version) {
                SearchDeleteJob::dispatch($model);
            }
        });

        parent::booted();
    }

    /**
     * @return HasMany<PageSectionBuilder, $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(PageSectionBuilder::class, 'page_builder_id', 'id');
    }

    public function scripts(): HasMany
    {
        return $this->hasMany(PageBuilderScript::class, 'page_builder_id', 'id');
    }

    /**
     * @return BelongsTo<SiteSectionType, $this>
     */
    public function sectionType(): BelongsTo
    {
        return $this->belongsTo(SiteSectionType::class, 'site_section_type_id', 'id');
    }

    public function scopeOfVersion(Builder $query, string $parentCopyId): void
    {
        $query->where(static function (Builder $query) use ($parentCopyId): void {
            $query->where('is_draft_version', true)
                ->where('copy_id', $parentCopyId);
        });
    }

    public function scopeVersion(Builder $query, string $id): void
    {
        $query->where(static function (Builder $query) use ($id): void {
            $query->where('is_draft_version', true)
                ->where('id', $id);
        });
    }

    public function scopeIsNotVersion(Builder $query): void
    {
        $query->where(static function (Builder $query): void {
            $query->where('is_draft_version', false)
                ->whereNull('copy_id');
        });
    }

    public function checkIsVersion(): bool
    {
        return $this->getAttribute('is_draft_version') || $this->getAttribute('copy_id') !== null;
    }

    public function seoSetting(): MorphOne
    {
        return $this->morphOne(SeoSetting::class, 'model');
    }

    public function publishSchedule(): MorphOne
    {
        return $this->morphOne(PublishSchedule::class, 'model');
    }

    public function parentPage(): BelongsTo
    {
        return $this->belongsTo(PageBuilder::class, 'parent_id', 'id');
    }

    public static function searchIndex(): string
    {
        return 'page_index';
    }

    public function searchType(): SearchType
    {
        return SearchType::PAGE;
    }

    public function getLink(): string
    {
        return config('app.url').app(PageBuilderService::class)->getPathByPageId($this->id);
    }

    public function getTitle(): ?string
    {
        $this->loadMissing(['tod']);

        return $this->tod?->title;
    }

    public function searchData(): SearchDocumentDto
    {
        $this->loadMissing(['tod']);

        return new SearchDocumentDto(
            id: $this->id,
            title: $this->tod?->title ?? '',
            active: $this->active,
            model: self::class,
            type: $this->searchType()->value,
            date: $this->updated_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
            content: ''
        );
    }

    public function isReadyForSearch(): bool
    {
        return $this->exists &&
            !$this->checkIsVersion() &&
            !$this->hiddenFromSearch() &&
            !empty($this->getTitle()) &&
            !empty($this->getLink());
    }

    #[Override] public static function getAllSearchable(): Collection
    {
        $excludedRoutes = [
            '404',
            '500',
            'news.detail',
        ];

        return self::isNotVersion()
            ->where('active', true)
            ->whereNotIn('route_name', $excludedRoutes)
            ->whereNotIn('id', TechnicalPage::allIds())
            ->whereHas('sections')
            ->get();
    }

    #[Override] public function scopeWithSearchAdditionalRelations(Builder $query): Builder
    {
        return $query->with(['tod']);
    }

    #[Override] public function searchResultAdditionalData(): array
    {
        return [
            'description' => $this->loadMissing(['tod'])->tod?->description,
        ];
    }

    private function hiddenFromSearch(): bool
    {
        return $this->hide_from_search || $this->hide_navigation;
    }

    private static function shouldSkipSave(): bool
    {
        if (app()->runningInConsole()) {
            $command = request()->server('argv')[1] ?? null;
            return in_array($command, ['migrate', 'migrate:fresh', 'migrate:rollback', 'migrate:refresh']);
        }
        return false;
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing(['tod']);

        return [
            'id' => $this->id,
            'title' => $this->tod?->title ?? '',
            'admin_title' => $this->tod?->admin_title ?? '',
            'url_pattern' => $this->url_pattern,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->exists &&
            $this->active &&
            !$this->checkIsVersion() &&
            !$this->hiddenFromSearch();
    }

    public function presenter(): PageBuilderPresenter
    {
        return new PageBuilderPresenter($this);
    }
}
