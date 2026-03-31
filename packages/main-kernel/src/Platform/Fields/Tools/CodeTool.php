<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class CodeTool extends EditorTool
{
    protected string $class = 'CodeTool';
    protected string $key = 'code';

    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
