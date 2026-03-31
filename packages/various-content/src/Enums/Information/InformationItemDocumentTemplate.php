<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemDocumentTemplate: string
{
    case DOCUMENT_BASE = 'document_base';
    case DOCUMENT_RIGHT = 'document_right';
    case DOCUMENT_GRAY = 'document_gray';

    public function template(): string
    {
        return match ($this) {
            self::DOCUMENT_BASE => 'various-content::chunks.information.types.document.document',
            self::DOCUMENT_RIGHT => 'various-content::chunks.information.types.document.document-right',
            self::DOCUMENT_GRAY => 'various-content::chunks.information.types.document.document-gray-bg',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::DOCUMENT_BASE => 'Документ основной',
            self::DOCUMENT_RIGHT => 'Документ справа',
            self::DOCUMENT_GRAY => 'Документ для серого фона'
        };
    }
}
