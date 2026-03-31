<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Various\Content\Views\Settings\NoteSettings;

/**
 * @implements Arrayable<string, mixed>
 */
class NoteDto implements Arrayable
{
    public function __construct(
        public string $title = '',
        public ?array $notes = [],
        public ?array $content = [],
        public ?SupportCollection $picture = null,
        public ?NoteSettings $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'notes' => $this->notes,
            'content' => $this->content,
            'picture' => $this->picture,
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
