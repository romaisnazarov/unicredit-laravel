<?php

declare(strict_types=1);

namespace Tech\Various\Content\Filters;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Tech\MainKernel\Filters\AbstractFilter;
use Tech\Various\Content\Models\News\NewsTranslation;

final class NewsFilter extends AbstractFilter
{
    public const string TITLE = 'title';
    public const string TAGS = 'tags';
    public const string DATE_FROM = 'date_from';
    public const string DATE_TO = 'date_to';
    public const string WITH_ATTACHMENTS = 'with_attachments';

    protected function getCallbacks(): array
    {
        return [
            self::ACTIVE => [$this, self::ACTIVE],
            self::LIMIT => [$this, self::LIMIT],
            self::TITLE => [$this, self::TITLE],
            self::TAGS => [$this, self::TAGS],
            self::DATE_FROM => [$this, self::DATE_FROM],
            self::DATE_TO => [$this, self::DATE_TO],
            self::WITH_ATTACHMENTS => [$this, self::WITH_ATTACHMENTS],
        ];
    }

    /**
     * @param array<int, string> $tagIds
     */
    public function tags(Builder $builder, array $tagIds): void
    {
        if (empty($tagIds)) {
            return;
        }

        $builder->whereHas('tags', static fn ($q) => $q->whereIn('news_tag_id', $tagIds));
    }

    public function date_from(Builder $builder, Carbon $value): void
    {
        $builder->whereRelation('translation', 'date', '>=', $value);
    }

    public function date_to(Builder $builder, Carbon $value): void
    {
        $builder->whereRelation('translation', 'date', '<=', $value);
    }

    public function title(Builder $builder, string $value): void
    {
        if (empty(mb_trim($value))) {
            return;
        }

        $builder->where(static function (Builder $query) use ($value): void {
            $query->whereRelation('translation', 'title', 'ILIKE', "%{$value}%");
        });
    }

    public function with_attachments(Builder $builder, bool $value): void
    {
        if ($value !== true) {
            return;
        }

        $builder->whereHas('translation', static fn (HasOne|NewsTranslation|Builder $q) => $q->with('attachments'));
    }
}
