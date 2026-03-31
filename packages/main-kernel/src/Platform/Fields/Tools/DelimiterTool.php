<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class DelimiterTool extends EditorTool
{
    protected string $class = 'Delimiter';
    protected string $key = 'delimiter';
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
