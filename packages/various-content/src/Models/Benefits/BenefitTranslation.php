<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Benefits;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperBenefitTranslation
 */
class BenefitTranslation extends Model
{
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'benefits',
        'benefit_id',
        'locale',
        'link',
        'link_caption',
        'link_as_button',
        'description_has_wrap',
        'title_class',
        'benefits_template',
        'with_title',
        'benefits_after_text',
        'content',
        'admin_title'
    ];

    protected $casts = [
        'benefits' => 'array',
        'content' => 'array'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::BENEFIT;
    }
}
