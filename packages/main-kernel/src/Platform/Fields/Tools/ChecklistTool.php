<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class ChecklistTool extends EditorTool
{
    protected string $class = 'Checklist';
    protected string $key = 'check_list';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
