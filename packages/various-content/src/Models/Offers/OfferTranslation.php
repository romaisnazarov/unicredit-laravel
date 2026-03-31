<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Offers;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperOfferTranslation
 */
final class OfferTranslation extends Model
{
    use Attachable;
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'buttons',
        'locale',
        'offer_id'
    ];

    protected $casts = [
        'buttons' => 'array'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::OFFER;
    }
}
