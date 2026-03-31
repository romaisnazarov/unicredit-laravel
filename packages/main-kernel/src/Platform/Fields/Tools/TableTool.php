<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class TableTool extends EditorTool
{
    protected string $class = 'Table';
    protected string $key = 'table';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
            'rows' => 2,
            'cols' => 3
        ], $config));
    }
}
