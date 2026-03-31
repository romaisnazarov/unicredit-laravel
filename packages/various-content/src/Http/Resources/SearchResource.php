<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;
use Tech\Various\Content\Models\SearchModel;

/**
 * @mixin SearchModel
 */
class SearchResource extends JsonResource
{
    #[Override] public function toArray(Request $request): array
    {
        return [
            'title' => strip_tags($this->getTitle()),
            'link' => $this->getLink(),
            'type' => $this->searchType()->value,
            ...$this->searchResultAdditionalData()
        ];
    }
}
