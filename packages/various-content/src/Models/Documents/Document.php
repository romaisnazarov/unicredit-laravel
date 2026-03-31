<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Documents;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Scout\Searchable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;
use Override;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\PublishSchedule\PublishSchedule;
use Tech\Various\Content\Dto\SearchDocumentDto;
use Tech\Various\Content\Enums\SearchType;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Presenters\DocumentPresenter;
use Tech\Various\Content\Services\Documents\DocumentService;

/**
 * @mixin IdeHelperDocument
 */
final class Document extends SearchModel
{
    use AsSource;
    use Filterable;
    use HasUuids;
    use Searchable;

    /** @use Translation<DocumentTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'hide_from_search',
        'legacy_url',
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
        //        'id' => Where::class,
    ];

    public static function searchIndex(): string
    {
        return 'document_index';
    }

    public function searchType(): SearchType
    {
        return SearchType::DOCUMENT;
    }

    public function getLink(): string
    {
        $this->loadMissing(['tod.attachments']);

        $attachment = $this->tod?->attachments->first();

        if ($attachment === null || empty($attachment->original_name)) {
            return '';
        }

        return url('/documents/'.rawurlencode($attachment->original_name));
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
            !$this->hide_from_search &&
            !empty($this->getTitle()) &&
            !empty($this->getLink());
    }

    #[Override]
    public function scopeWithSearchAdditionalRelations(Builder $query): Builder
    {
        return $query->with(['tod.attachments']);
    }

    #[Override]
    public function searchResultAdditionalData(): array
    {
        $attachment = $this->loadMissing('tod.attachments')
            ->tod?->attachments?->first();
        $size = app(DocumentService::class)::formatFileSize($attachment?->size ?? 0);

        return [
            'icon-slug' => $attachment?->extension,
            'size' => $size,
        ];
    }

    public function publishSchedule(): MorphOne
    {
        return $this->morphOne(PublishSchedule::class, 'model');
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing(['tod.attachments']);

        return [
            'id' => $this->id,
            'title' => $this->tod?->title ?? '',
            'original_name' => $this->tod?->attachments->first()?->orginal_name ?? ''
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->exists &&
            !$this->hide_from_search;
    }

    public function presenter(): DocumentPresenter
    {
        return new DocumentPresenter($this);
    }
}
