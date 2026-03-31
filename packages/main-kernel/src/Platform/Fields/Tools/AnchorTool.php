<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class AnchorTool extends EditorTool
{
    protected string $class = 'Anchor';
    protected string $key = 'anchor';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
