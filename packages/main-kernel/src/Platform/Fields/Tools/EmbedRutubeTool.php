<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class EmbedRutubeTool extends EditorTool
{
    protected string $class = 'EmbedRutube';
    protected string $key = 'embed_rutube';
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
