<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Illuminate\Contracts\Support\Arrayable;

readonly class ViewTypeDto implements Arrayable
{
    public function __construct(
        private string $template,
        private ?array $data = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'template' => $this->template,
            'data' => $this->data,
        ];
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function getData(): ?array
    {
        return $this->data;
    }
}
