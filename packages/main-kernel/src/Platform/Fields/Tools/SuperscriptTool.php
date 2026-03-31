<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class SuperscriptTool extends EditorTool
{
    protected string $class = 'Superscript';
    protected string $key = 'superscript';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
