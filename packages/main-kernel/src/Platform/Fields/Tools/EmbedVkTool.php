<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class EmbedVkTool extends EditorTool
{
    protected string $class = 'EmbedVk';
    protected string $key = 'embed_vk';
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }
}
