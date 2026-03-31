<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\UniversalCards;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperUniversalCardTranslation
 */
class UniversalCardTranslation extends Model
{
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'post_description',
        'buttons',
        'description_list',
        'universal_card_id',
        'locale',
    ];

    protected $casts = [
        'buttons' => 'array',
        'description_list' => 'array'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::UNIVERSAL_CARD;
    }
}
