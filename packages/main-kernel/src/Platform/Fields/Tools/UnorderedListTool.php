<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class UnorderedListTool extends EditorTool
{
    protected string $class = 'UnorderedList';
    protected string $key = 'unordered_list';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
