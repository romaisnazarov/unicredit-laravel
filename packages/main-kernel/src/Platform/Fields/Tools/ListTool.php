<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class ListTool extends EditorTool
{
    protected string $class = 'List';
    protected string $key = 'list';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
