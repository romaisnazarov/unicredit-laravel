<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Orchid\Attachment\Models\Attachment;

class AttachmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Attachment $attachment */
        $attachment = $this->resource;

        return [
            'url' => $attachment->relative_url,
            'alt' => $attachment->alt,
            'description' => $attachment->description,
            'original_name' => $attachment->original_name,
            'extension' => $attachment->extension,
            'size' => $attachment->size,
            'human_size' => $attachment->human_size ?? null
        ];
    }
}
