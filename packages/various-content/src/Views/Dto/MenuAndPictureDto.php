<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class MenuAndPictureDto implements Arrayable
{
    public function __construct(
        public string $title,
        public ?string $description,
        public SupportCollection $picture,
        public ?string $button_caption = null,
        public ?string $button_link = null,
        public ?SupportCollection $menu = null,
        public ?SectionSettings $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'button_caption' => $this->button_caption,
            'button_link' => $this->button_link,
            'picture' => $this->picture->toArray(),
            'menu' => $this->menu->toArray(),
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
