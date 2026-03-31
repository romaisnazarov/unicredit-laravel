<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

class ResponsiveGalleryTool extends EditorTool
{
    protected string $class = 'ResponsiveGallery';
    protected string $key = 'responsive_gallery';

    public function __construct(array $config = [])
    {
        parent::__construct(array_merge([
            'uploadUrl' => route('dashboard.editor.upload.image'),
            'getUrlsUrl' => route('dashboard.editor.image.list'),
            'deleteUrl' => route('dashboard.editor.image.delete'),
            'additionalRequestData' => [
                '_token' => csrf_token()
            ],
        ], $config));
    }
}
