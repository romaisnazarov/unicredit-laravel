<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Documents;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Documents\PageSectionBuilderDocument;

final class PageSectionBuilderDocumentRepository
{
    public function __construct(
        private PageSectionBuilderDocument $model
    ) {
    }

    public function multiInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function getBySectionId(string $sectionId): Collection
    {
        return $this->model::query()
            ->with([
                'document' => static fn ($query) => $query->with(['tod'])
            ])
            ->where('page_section_builder_id', $sectionId)
            ->orderBy('sort')
            ->get();
    }

    public function getDocumentsIdBySectionId(string $sectionId): Collection
    {
        return $this->model::query()
            ->select(['document_id'])
            ->where('page_section_builder_id', $sectionId)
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
