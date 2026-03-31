<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Orchid\Attachment\Models\Attachment;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tech\Various\Content\Enums\AttachmentType;

final class PublicDocumentController extends Controller
{
    /**
     * Скачивание документа по original_name из таблицы attachments
     */
    public function download(string $filename): StreamedResponse
    {
        $decodedFilename = urldecode($filename);

        $attachment = Attachment::query()
            ->where('group', AttachmentType::DOCUMENT->value)
            ->where('original_name', $decodedFilename)
            ->first();

        if (!$attachment) {
            abort(404, 'Документ не найден: '.$decodedFilename);
        }

        return $attachment->download([
            'Content-Disposition' => 'inline; filename="'.$attachment->original_name.'"',
        ]);
    }
}
