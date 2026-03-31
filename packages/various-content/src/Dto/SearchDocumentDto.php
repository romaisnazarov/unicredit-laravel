<?php

declare(strict_types=1);

namespace Tech\Various\Content\Dto;

class SearchDocumentDto
{
    public function __construct(
        public string $id,
        public string $title,
        public bool $active,
        public string $model,
        public string $type,
        public string $date,
        public ?string $content = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'active' => $this->active,
            'model' => $this->model,
            'type' => $this->type,
            'date' => $this->date,
            'content' => $this->content,
        ];
    }
}
