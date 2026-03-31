<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class SubscriptTool extends EditorTool
{
    protected string $class = 'Subscript';
    protected string $key = 'subscript';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'inlineToolbar' => true,
        ], $config));
    }
}
