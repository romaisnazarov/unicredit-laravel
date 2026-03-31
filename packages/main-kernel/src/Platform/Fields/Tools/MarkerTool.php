<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class MarkerTool extends EditorTool
{
    protected string $class = 'Marker';
    protected string $key = 'marker';

    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
