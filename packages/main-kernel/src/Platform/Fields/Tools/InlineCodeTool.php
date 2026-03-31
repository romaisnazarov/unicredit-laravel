<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class InlineCodeTool extends EditorTool
{
    protected string $class = 'InlineCode';
    protected string $key = 'inline_code';
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
