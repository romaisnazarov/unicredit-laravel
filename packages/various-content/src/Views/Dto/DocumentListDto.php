<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Views\Settings\DocumentListSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class DocumentListDto implements Arrayable
{
    /**
     * @param Collection<int, Document> $documents
     */
    public function __construct(
        public Collection $documents,
        public ?DocumentListSettings $settings = null,
        public string $title = '',
        public ?string $description = '',
        public ?string $id = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'documents' => $this->documents,
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
