<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class CustomTableTool extends EditorTool
{
    protected string $class = 'CustomTable';
    protected string $key = 'custom_table';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'rows' => 3,
            'cols' => 4
        ], $config));
    }
}
