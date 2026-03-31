<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;
use Tech\Various\Content\Models\News\News;

class NewsListResource extends JsonResource
{
    #[Override] public function toArray(Request $request): array
    {
        /** @var News $news */
        $news = $this->resource;

        return [
            'title' => strip_tags($news->tod->title),
            'tags' => NewsTagResource::collection($news->tags),
            'date' => $news->tod->date?->format('d.m.Y'),
            'link' => route('news.detail', ['slug' => $news->slug]),
        ];
    }
}
