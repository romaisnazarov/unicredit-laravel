<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Documents;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Traits\Translatable;

/**
 * @property Collection|Attachment $attachments
 * @mixin IdeHelperDocumentTranslation
 */
final class DocumentTranslation extends Model
{
    use Attachable;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'admin_title',
        'document_id',
        'locale'
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
