<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Dto;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
final class PageOpenSearchDto implements Arrayable
{
    public function __construct(
        private string $title,
        private ?string $body,
        private string $link,
        private string $locale,
        private string $pageId,
        private ?string $siteSectionId = null,
        private ?string $entityName = null,
        private ?string $entityId = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'link' => $this->link,
            'locale' => $this->locale,
            'page_id' => $this->pageId,
            'site_section_id' => $this->siteSectionId,
            'entity_name' => $this->entityName,
            'entity_id' => $this->entityId
        ];
    }
}
