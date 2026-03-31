<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class NumberedListTool extends EditorTool
{
    protected string $class = 'NumberedList';
    protected string $key = 'numbered_list';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
