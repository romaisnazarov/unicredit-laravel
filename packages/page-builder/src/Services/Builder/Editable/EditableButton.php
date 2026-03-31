<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder\Editable;

readonly class EditableButton implements EditableButtonContract
{
    public function __construct(
        private string $label,
        private string $url,
        private ?string $target = null
    ) {
    }

    public function label(): string
    {
        return $this->label;
    }

    public function url(): string
    {
        return $this->url;
    }

    public function target(): ?string
    {
        return $this->target;
    }
}
