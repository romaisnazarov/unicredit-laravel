<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperPageSectionBuilderTranslation
 */
final class PageSectionBuilderTranslation extends Model
{
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'admin_title',
        'description',
        'settings',
        'data',
        'locale',
        'section_id'
    ];

    protected $casts = [
        'data' => 'array',
        'settings' => 'array'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::FIRST_SECTION_PICTURE;
    }

    /**
     * @return BelongsTo<PageSectionBuilder, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSectionBuilder::class, 'section_id', 'id');
    }
}
