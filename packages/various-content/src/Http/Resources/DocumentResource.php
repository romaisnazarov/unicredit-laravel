<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Orchid\Attachment\Models\Attachment;
use Override;
use Tech\MainKernel\Http\Resources\AttachmentResource;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\Documents\DocumentTranslation;

class DocumentResource extends JsonResource
{
    #[Override] public function toArray(Request $request): array
    {
        /** @var Document $doc */
        $doc = $this->resource;

        /** @var DocumentTranslation $docTranslation */
        $docTranslation = $doc->tod;

        return [
            'title' => $docTranslation->getAttribute('title'),
            'attachment' => $docTranslation->attachments->map(static fn (Attachment $attachment) => AttachmentResource::make($attachment)),
        ];
    }
}
