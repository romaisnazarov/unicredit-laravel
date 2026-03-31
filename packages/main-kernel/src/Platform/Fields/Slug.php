<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields;

use Orchid\Screen\Concerns\ComplexFieldConcern;
use Orchid\Screen\Fields\Input;

class Slug extends Input implements ComplexFieldConcern
{
    protected $view = 'main-kernel::platform.fields.slug';

    public function target(string $fieldName): self
    {
        return $this->addBeforeRender(function () use ($fieldName): void {
            $this->set('target', $fieldName);
        });
    }

    public function watch(bool $enabled = true): self
    {
        return $this->addBeforeRender(function () use ($enabled): void {
            $this->set('watch', $enabled);
        });
    }
}
