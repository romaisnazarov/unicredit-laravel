<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;
use Orchid\Attachment\Attachable;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperInformationItemTranslation
 */
class InformationItemTranslation extends Model
{
    use AsSource;
    use Attachable;
    use OnePictureAttachable;
    use Translatable;
    public $timestamps = false;

    public $fillable = [
        'data',
        'settings',
        'information_item_id',
        'locale',
        'content',
    ];

    protected $casts = [
        'data' => 'array',
        'settings' => 'array',
        'content' => 'array',
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::INFORMATION_ITEM;
    }


    public static function rightPictureGroupType(): AttachmentType
    {
        return AttachmentType::INFORMATION_ITEM_RIGHT;
    }

    /**
     * @return SupportCollection<string, Attachment>
     */
    public function rightPicture(): SupportCollection
    {
        return $this->collectAndFilterSinglePicture([
            BreakpointEnum::XXL->name => $this->rightPictureXxl(),
            BreakpointEnum::LG->name => $this->rightPictureLg(),
            BreakpointEnum::XS->name => $this->rightPictureXs(),
        ]);
    }

    public function rightPictureXxl(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'right_picture',
            self::rightPictureGroupType(),
            BreakpointEnum::XXL,
        )->first();
    }

    public function rightPictureXs(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'right_picture',
            self::rightPictureGroupType(),
            BreakpointEnum::XS,
        )->first();
    }

    public function rightPictureLg(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'right_picture',
            self::rightPictureGroupType(),
            BreakpointEnum::LG,
        )->first();
    }
}
