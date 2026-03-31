<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
final class AccordionDto implements Arrayable
{
    public function __construct(
        public string $title,
        public string $text = '',
        public bool $isRawText = false,
        public array $buttons = [],
        public bool $isTopLine = false,
        public array $contents = [],
        public array $documents = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'title'      => $this->title,
            'text'       => $this->text,
            'isRawText'  => $this->isRawText,
            'buttons'    => $this->buttons,
            'isTopLine'       => $this->isTopLine,
            'contents'   => $this->contents,
            'documents'   => $this->documents,
        ];
    }
}
