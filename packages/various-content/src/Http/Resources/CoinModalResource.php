<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Http\Resources\AttachmentResource;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Models\Coins\CoinTranslation;

class CoinModalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Coin $coin */
        $coin = $this->resource;

        /** @var CoinTranslation $coinTranslation */
        $coinTranslation = $coin->tod;

        return [
            'title' => $coinTranslation->getAttribute('title'),
            'content' => json_decode($coinTranslation->getAttribute('content'), true),
            'preview_picture' => $coinTranslation->picture()->map(static fn (Attachment $attachment) => AttachmentResource::make($attachment)),
            'detail_picture' => $coinTranslation->detailPicture()->map(static fn (Attachment $attachment) => AttachmentResource::make($attachment)),
        ];
    }
}
