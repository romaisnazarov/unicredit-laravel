<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder\Editable;

interface EditableButtonContract
{
    public function label(): string;
    public function url(): string;

    public function target(): ?string;
}
