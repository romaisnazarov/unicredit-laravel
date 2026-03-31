<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\SeoSettings;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Orchid\Attachment\Attachable;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Jobs\Sitemap\UpdateSitemapFileJob;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

/**
 * @mixin IdeHelperSeoSetting
 */
class SeoSetting extends Model
{
    use Attachable;

    protected $fillable = [
        'page_title',
        'redirect_page_builder_id',
        'noindex',
        'nofollow',
        'canonical_alternate',
        'meta_data',
        'og_data',
        'redirect',
        'model_id',
        'model_type',
        'hide_from_sitemap',
    ];

    protected $casts = [
        'noindex' => 'boolean',
        'nofollow' => 'boolean',
        'canonical_alternate' => 'array',
        'meta_data' => 'array',
        'og_data' => 'array',
        'redirect' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::created(static function (self $seoSetting): void {
            if (!self::shouldSkipSave()) {
                dispatch(new UpdateSitemapFileJob())->afterCommit();
            }
        });
        static::updated(static function (self $seoSetting): void {
            if ($seoSetting->isDirty('hide_from_sitemap') && !self::shouldSkipSave()) {
                dispatch(new UpdateSitemapFileJob())->afterCommit();
            }
        });
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function redirectPageBuilder(): BelongsTo
    {
        return $this->belongsTo(PageBuilder::class, 'redirect_page_builder_id');
    }

    public function getAttachments(): Collection
    {
        $attachmentHashes = $this->og_data['og:image'] ?? [];

        if (empty($attachmentHashes)) {
            return new Collection();
        }

        return Attachment::query()
            ->whereIn('hash', $attachmentHashes)
            ->get()
            ->unique('hash');
    }

    private static function shouldSkipSave(): bool
    {
        if (app()->runningInConsole()) {
            $command = request()->server('argv')[1] ?? null;
            return in_array($command, ['migrate', 'migrate:fresh', 'migrate:rollback', 'migrate:refresh']);
        }
        return false;
    }
}
