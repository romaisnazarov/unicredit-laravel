<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Models\Banners\Banner;

/**
 * @implements Arrayable<string, mixed>
 */
final class ApprecriationDto implements Arrayable
{
    public function __construct(
        public string $title,
        public $items,
        public ?Banner $mainBanner = null,
        public ?Collection $img = null,
        public ?array $data = [],
        public string $button_caption = '',
        public string $button_link = '',
        public ?string $chunk_name = null,
        public ?SectionSettings $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'items' => $this->items,
            'banner' => $this->mainBanner,
            'img' => $this->img,
            'data' => $this->data,
            'button_caption' => $this->button_caption,
            'button_link' => $this->button_link,
            'chunk_name' => $this->chunk_name,
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
