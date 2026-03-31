<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class EmbedTool extends EditorTool
{
    protected string $class = 'Embed';
    protected string $key = 'embed';
    public function __construct(array $config = [])
    {
        parent::__construct([
            'inlineToolbar' => true,
            'services' => [
                'youtube' => true,
                'vimeo' => true
            ]
        ]);
    }
}
