<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Illuminate\Support\Collection as SupportCollection;
use Orchid\Attachment\Attachable;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Enums\AttachmentType;

trait OnePictureAttachable
{
    use Attachable;
    use AttachmentGroupSlicable;

    abstract protected static function pictureGroupType(): AttachmentType;

    /**
     * @return SupportCollection<string, Attachment>
     */
    public function picture(): SupportCollection
    {
        return $this->collectAndFilterSinglePicture([
            BreakpointEnum::XS->name => $this->pictureXs(),
            BreakpointEnum::LG->name => $this->pictureLg(),
            BreakpointEnum::XXL->name => $this->pictureXxl(),
        ]);
    }

    public function pictureXxl(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'picture',
            $this->pictureGroupType(),
            BreakpointEnum::XXL,
        )->first();
    }

    public function pictureXs(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'picture',
            $this->pictureGroupType(),
            BreakpointEnum::XS,
        )->first();
    }

    public function pictureLg(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'picture',
            $this->pictureGroupType(),
            BreakpointEnum::LG,
        )->first();
    }

    public static function pictureGroup(BreakpointEnum $breakpoint, ?AttachmentType $pictureGroupType = null): string
    {
        return self::group($pictureGroupType ?? self::pictureGroupType(), $breakpoint);
    }
}
