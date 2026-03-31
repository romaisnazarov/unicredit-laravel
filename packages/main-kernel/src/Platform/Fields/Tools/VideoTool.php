<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class VideoTool extends EditorTool
{
    protected string $class = 'ImageTool';
    protected string $key = 'video';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'captionPlaceholder' => 'Ссылка на видео',
            'features' => [
                'caption' => "optional",
                'border' => false,
                'background' => false,
                'stretch' => false,
            ],
            'endpoints' => [
                'byFile' => route('dashboard.editor.upload.image'),
                'byUrl' => route('dashboard.editor.fetch.image')
            ],
            'additionalRequestData' => [
                'group' => 'editor_js',
                'return_id' => true,
                '_token' => csrf_token()
            ],
        ], $config));

        $this->setToolbox([
            'title' => 'Видео с постером',
            'icon' => ''
        ]);
    }
}
