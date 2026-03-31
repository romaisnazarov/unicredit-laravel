<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Coins;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperCoinTranslation
 */
class CoinTranslation extends Model
{
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'content',
        'coin_id',
        'locale'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::COIN;
    }


    public static function detailPictureGroupType(): AttachmentType
    {
        return AttachmentType::COIN_DETAIL;
    }

    /**
     * @return SupportCollection<string, Attachment>
     */
    public function detailPicture(): SupportCollection
    {
        return $this->collectAndFilterSinglePicture([
            BreakpointEnum::XXL->name => $this->detailPictureXxl(),
            BreakpointEnum::LG->name => $this->detailPictureLg(),
            BreakpointEnum::XS->name => $this->detailPictureXs(),
        ]);
    }

    public function detailPictureXxl(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'detail_picture',
            self::detailPictureGroupType(),
            BreakpointEnum::XXL,
        )->first();
    }

    public function detailPictureXs(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'detail_picture',
            self::detailPictureGroupType(),
            BreakpointEnum::XS,
        )->first();
    }

    public function detailPictureLg(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'detail_picture',
            self::detailPictureGroupType(),
            BreakpointEnum::LG,
        )->first();
    }

    public static function detailPictureGroup(BreakpointEnum $breakpoint, ?AttachmentType $pictureGroupType = null): string
    {
        return self::group($pictureGroupType ?? self::detailPictureGroupType(), $breakpoint);
    }
}
