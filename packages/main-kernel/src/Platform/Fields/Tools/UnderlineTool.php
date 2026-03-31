<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class UnderlineTool extends EditorTool
{
    protected string $class = 'Underline';
    protected string $key = 'underline';

    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
