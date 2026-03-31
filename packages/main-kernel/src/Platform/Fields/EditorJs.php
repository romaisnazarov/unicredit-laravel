<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields;

use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Orchid\Screen\Concerns\Multipliable;
use Orchid\Screen\Field;
use Tech\MainKernel\Platform\Fields\Tools\EditorTool;

class EditorJs extends Field
{
    use Multipliable;

    protected $view = 'main-kernel::platform.fields.editorjs';

    protected $attributes = [
        'name' => '',
        'value' => '',
        'tools' => [],
        'content' => '{}'
    ];

    protected $inlineAttributes = [
        'name',
        'placeholder',
        'tools',
        'value',
        'content'
    ];

    public function value($value = ''): static
    {
        $this->set('value', $value);
        return $this;
    }

    public function tools(array $tools): self
    {
        $this->set('tools', collect($tools)->mapWithKeys(static fn (EditorTool $tool) => [$tool->getKey() => $tool->toArray()])->toArray());

        return $this;
    }

    public function content(string $json): self
    {
        $this->set('content', $json);
        return $this;
    }

    protected function getAllowAttributes(): ComponentAttributeBag
    {
        $allow = array_merge($this->universalAttributes, $this->inlineAttributes);

        $attributes = collect($this->getAttributes())
            ->filter(static fn ($value, $attribute) => Str::is($allow, $attribute))
            ->toArray();

        return new ComponentAttributeBag()->merge($attributes, false);
    }
}
