<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class StrikethroughTool extends EditorTool
{
    protected string $class = 'Strikethrough';
    protected string $key = 'strikethrough';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
