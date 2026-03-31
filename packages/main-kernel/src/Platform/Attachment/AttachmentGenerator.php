<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Attachment;

use Illuminate\Support\Str;
use Orchid\Attachment\Engines\Generator;

final class AttachmentGenerator extends Generator
{
    /**
     * @inheritdoc
     */
    public function path(): string
    {
        return sprintf("public/files/%s/%s", date('Y'), Str::substr($this->name(), 0, 4));
    }
}
