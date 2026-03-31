<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;
use Tech\Various\Content\Models\News\NewsTag;

class NewsTagResource extends JsonResource
{
    #[Override] public function toArray(Request $request): array
    {
        /** @var NewsTag $news */
        $tag = $this->resource;

        return [
            'id' => $tag->id,
            'title' => $tag->title,
            'color' => $tag->getColor()?->class()
        ];
    }
}
