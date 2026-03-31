<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class QuoteTool extends EditorTool
{
    protected string $class = 'Quote';
    protected string $key = 'quote';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'quotePlaceholder'  => 'Введите цитату',
            'captionPlaceholder' => 'Автор цитаты'
        ], $config));
    }
}
