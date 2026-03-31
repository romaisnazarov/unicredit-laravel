<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\News;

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
 * @mixin IdeHelperNewsTranslation
 */
final class NewsTranslation extends Model
{
    use AsSource;
    use Attachable;
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'short_description',
        'description',
        'date',
        'news_id',
        'content',
        'locale',
    ];

    protected $casts = [
        'date' => 'immutable_datetime',
        'content' => 'array'
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::NEWS;
    }

    protected static function pictureDetailGroupType(): AttachmentType
    {
        return AttachmentType::NEWS_DETAIL;
    }

    public function setContentAttribute($value): void
    {
        if (is_string($value) && json_validate($value)) {
            $this->attributes['content'] = $value;
            return;
        }

        $this->attributes['content'] = json_encode($value);
    }

    public function pictureDetail(): SupportCollection
    {
        return $this->collectAndFilterSinglePicture([
            BreakpointEnum::XXL->name => $this->pictureDetailXxl(),
            BreakpointEnum::LG->name => $this->pictureDetailLg(),
            BreakpointEnum::XS->name => $this->pictureDetailXs(),
        ]);
    }

    public function pictureDetailXxl(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'pictureDetail',
            $this->pictureDetailGroupType(),
            BreakpointEnum::XXL,
        )->first();
    }

    public function pictureDetailXs(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'pictureDetail',
            $this->pictureDetailGroupType(),
            BreakpointEnum::XS,
        )->first();
    }

    public function pictureDetailLg(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroupByBreakpoint(
            'pictureDetail',
            $this->pictureDetailGroupType(),
            BreakpointEnum::LG,
        )->first();
    }

    public static function pictureDetailGroup(BreakpointEnum $breakpoint): string
    {
        return self::group(self::pictureDetailGroupType(), $breakpoint);
    }
}
