<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class HeaderTool extends EditorTool
{
    protected string $class = 'Header';
    protected string $key = 'header';
    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'placeholder' => 'Введите заголовок',
            'levels'      => [1, 2, 3, 4, 5, 6],
            'defaultLevel' => 2
        ], $config));
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        return  [
            ...$data,
            'inlineToolbar' => true
        ];
    }
}
