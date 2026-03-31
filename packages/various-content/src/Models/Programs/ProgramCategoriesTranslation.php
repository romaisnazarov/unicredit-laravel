<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Programs;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperProgramCategoriesTranslation
 */
final class ProgramCategoriesTranslation extends Model
{
    use AsSource;
    use Attachable;
    use OnePictureAttachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'program_categories_id',
        'locale',
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::NEWS;
    }
}
