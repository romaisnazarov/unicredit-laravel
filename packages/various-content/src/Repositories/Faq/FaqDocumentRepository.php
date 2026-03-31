<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Faq;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Faq\FaqDocument;

class FaqDocumentRepository
{
    public function __construct(
        protected FaqDocument $model
    ) {
    }

    public function getByFaqId(string $faqId): Collection
    {
        return $this->model::query()->with([
            'document' => static fn ($query) => $query->with(['tod'])
        ])
            ->where('faq_id', $faqId)
            ->orderBy('sort')
            ->get();
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }
}
