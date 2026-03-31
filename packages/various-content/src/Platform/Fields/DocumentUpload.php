<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Fields;

use Orchid\Screen\Fields\Upload;

/**
 * Кастомное поле Upload для документов
 * Использует кастомный view с document-upload контроллером
 */
class DocumentUpload extends Upload
{
    /** @var string */
    protected $view = 'various-content::fields.document-upload';
}
