<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Banners;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Casts\AsCollectionValue;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperBannerTranslation
 */
final class BannerTranslation extends Model
{
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'footnote_description',
        'button_caption',
        'button_link',
        'tab_title',
        'bullets',
        'banner_id',
        'locale',
        'description_position_top',
        'button_target_blank',
        'admin_title',
        'data',
    ];

    protected $casts = [
        'bullets' => AsCollectionValue::class.':'.BannerBullet::class,
        'data' => 'array',
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::BANNER;
    }
}
