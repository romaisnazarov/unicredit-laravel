<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Faq;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\AttachmentGroupSlicable;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperFaqTranslation
 */
class FaqTranslation extends Model
{
    use AttachmentGroupSlicable;
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title', 'content', 'faq_id', 'locale'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::FAQ;
    }
}
