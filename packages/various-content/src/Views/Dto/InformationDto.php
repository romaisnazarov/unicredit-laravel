<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class InformationDto implements Arrayable
{
    public function __construct(
        public Collection $info,
        public ?string $title = null,
        public ?int $tab_count = null,
        public ?string $tab_mobile_type = null,
        public ?int $hide_caption = null,
        public ?array $dictionary = [],
        public ?SectionSettings $settings = null,
        public ?string $section_id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'info' => $this->info,
            'title' => $this->title,
            'tab_count' => $this->tab_count,
            'tab_mobile_type' => $this->tab_mobile_type,
            'hide_caption' => $this->hide_caption,
            'dictionary' => $this->dictionary,
            'settings' => $this->settings,
            'section_id' => $this->section_id,
        ];
    }
}
