<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class TableDto implements Arrayable
{
    public function __construct(
        public string $title,
        public array $items,
        public array $columns,
        public ?bool $showHeader = false,
        public ?string $tableClass = null,
        public ?string $source = null,
        public ?SectionSettings $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'items' => $this->items,
            'columns' => $this->columns,
            'showHeader' => $this->showHeader,
            'tableClass' => $this->tableClass,
            'source' => $this->source,
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
