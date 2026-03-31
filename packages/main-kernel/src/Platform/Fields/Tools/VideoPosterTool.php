<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class VideoPosterTool extends EditorTool
{
    protected string $class = 'VideoPoster';
    protected string $key = 'video_poster';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'uploadImageUrl' => route('dashboard.editor.upload.image'),
            'uploadVideoUrl' => route('dashboard.editor.upload.video'),
            'getUrlsUrl' => route('dashboard.editor.image.list'),
            'deleteUrl' => route('dashboard.editor.image.delete'),
            'additionalRequestData' => [
                '_token' => csrf_token()
            ],
        ], $config));
    }
}
