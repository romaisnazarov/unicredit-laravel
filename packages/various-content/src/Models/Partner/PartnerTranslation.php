<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Partner;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Traits\AttachmentGroupSlicable;
use Tech\MainKernel\Traits\Translatable;
use Tech\Various\Content\Enums\AttachmentType;

/**
 * @mixin IdeHelperPartnerTranslation
 */
final class PartnerTranslation extends Model
{
    use AttachmentGroupSlicable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'partner_id',
        'locale',
    ];

    public function picture(): ?Attachment
    {
        return $this->makeAndGetAttributeFromAttachmentsByGroup(
            'picture',
            AttachmentType::PARTNER->value,
        )->first();
    }
}
