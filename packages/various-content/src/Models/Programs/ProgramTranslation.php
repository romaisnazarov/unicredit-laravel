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
 * @mixin IdeHelperProgramTranslation
 */
final class ProgramTranslation extends Model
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
        'tag',
        'date',
        'program_id',
        'locale',
        'buttons',
        'content',
        'settings',
        'admin_title'
    ];

    protected $casts = [
        'date' => 'immutable_datetime',
        'buttons' => 'array',
        'content' => 'array',
        'settings' => 'array',
    ];

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::NEWS;
    }
}
