<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class EditorDto implements Arrayable
{
    public function __construct(
        public string $title,
        public SectionSettings $settings,
        public array $content = [],
        public string $button_caption = '',
        public string $button_link = '',
        public string $id = ''
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'settings' => $this->settings,
            'content' => $this->content,
            'button_caption' => $this->button_caption,
            'button_link' => $this->button_link,
            'id' => $this->id,
        ];
    }
}
