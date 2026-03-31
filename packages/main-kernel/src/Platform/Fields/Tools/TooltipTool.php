<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class TooltipTool extends EditorTool
{
    protected string $class = 'Tooltip';
    protected string $key = 'tooltip';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
