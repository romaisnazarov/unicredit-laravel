<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Header;
use Tech\Various\Content\Http\Requests\DocumentRequest;
use Tech\Various\Content\Http\Resources\DocumentResource;
use Tech\Various\Content\Services\Documents\DocumentService;

final class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentService $docService
    ) {
    }

    #[Endpoint('Получение документа по ID', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[Response('{
        "data": {
            "title": "Тариф за обслуживание карты EXTRA",
            "attachment": [
                {
                    "url": "/storage/2025/09/15/9bed6d9b2e9b4d2629ad72aedd33fe419bebdbe4.pdf",
                    "alt": null,
                    "description": null,
                    "original_name": "Tariff_card_EXTRA.pdf",
                    "extension": "pdf",
                    "size": 589238
                }
            ]
        }
    }')]
    public function showForEditor(DocumentRequest $request): DocumentResource
    {
        $document = $this->docService->getById($request->validated('uuid'));

        return DocumentResource::make($document);
    }
}
