<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class WarningTool extends EditorTool
{
    protected string $class = 'Warning';
    protected string $key = 'warning';

    public function __construct(array $config = [])
    {
        parent::__construct([
            'titlePlaceholder' => 'Заголовок предупреждения',
            'messagePlaceholder' => 'Текст предупреждения'
        ]);
    }
}
