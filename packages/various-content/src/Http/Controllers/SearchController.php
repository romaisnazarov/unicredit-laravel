<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\QueryParam;
use Knuckles\Scribe\Attributes\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Tech\Various\Content\Http\Requests\SearchRequest;
use Tech\Various\Content\Http\Requests\SearchSuggestionRequest;
use Tech\Various\Content\Http\Resources\SearchResource;
use Tech\Various\Content\Services\SearchService;

class SearchController extends Controller
{
    public function __construct(
        private readonly SearchService $searchService
    ) {
    }

    #[Group('Search', 'Глобальный поиск')]
    #[Endpoint('Глобальный поиск', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[UrlParam("title", "string", "Заголовок (поиск)", required: false, example: "Страхование")]
    #[UrlParam("type", "array", "Тип", required: false, example: "type[]=news&type[]=documents")]
    #[UrlParam("per_page", "int", "Количество отображаемых эелементов", required: false, example: "10")]
    #[UrlParam("page", "int", "Номер страницы", required: false, example: "1")]
    #[UrlParam("active", "boolean", "Активность", required: false, example: "true")]
    #[Response([
        "data" => [
            [
                "title" => "Страхование «Лучшее — детям!»",
                "link" => "/ru/o-nas/novosti/strahovanie-luchshee-detyam",
                "type" => "news"
            ],
            [
                "title" => "Тариф за обслуживание карты EXTRA",
                "link" => "/storage/2025/08/04/5dcf1d8b6652cea32139f7bf1f8f423b83045929.pdf",
                "type" => "document"
            ]
        ],
        "links" => [
            "first" => "/api/v1/search?page=1",
            "last" => "/api/v1/search?page=3",
            "prev" => null,
            "next" => "/api/v1/search?page=2"
        ],
        "meta" => [
            "current_page" => 1,
            "from" => 1,
            "last_page" => 3,
            "links" => [
                [
                    "url" => null,
                    "label" => "pagination.previous",
                    "active" => false
                ],
                [
                    "url" => "/api/v1/search?page=1",
                    "label" => "1",
                    "active" => true
                ],
                [
                    "url" => "/api/v1/search?page=2",
                    "label" => "2",
                    "active" => false
                ],
                [
                    "url" => "/api/v1/search?page=3",
                    "label" => "3",
                    "active" => false
                ],
                [
                    "url" => "/api/v1/search?page=2",
                    "label" => "pagination.next",
                    "active" => false
                ]
            ],
            "path" => "/api/v1/search",
            "per_page" => 2,
            "to" => 2,
            "total" => 6
        ]
    ])]
    public function index(SearchRequest $request): AnonymousResourceCollection
    {
        $requestDataForFilter = $request->sanitised();
        $searchResult = $this->searchService->search($requestDataForFilter);
        $result = $this->searchService
            ->getSearchPaginate($searchResult, $requestDataForFilter['per_page'], $requestDataForFilter['page']);

        return SearchResource::collection($result);
    }

    #[Group('Search', 'Глобальный поиск')]
    #[Endpoint('Подсказки поиска', 'Возвращает подсказки для поисковой строки')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[QueryParam("q", "string", "Поисковый запрос", required: true, example: "страх")]
    #[QueryParam("limit", "int", "Максимум подсказок", required: true, example: 5)]
    #[Response([
        "data" => [
            [
                "title" => "Страхование",
                "type" => "news"
            ],
            [
                "title" => "Страхование жизни с доверительным управлением «Инвестор 4.1»",
                "type" => "document"
            ],
            [
                "title" => "Страхование «Лучшее — детям!»",
                "type" => "news"
            ],
            [
                "title" => "Информация о страховых компаниях",
                "type" => "page"
            ],
            [
                "title" => "Памятка клиенту к страховому сертификату",
                "type" => "document"
            ]
        ]
    ])]
    public function suggestions(SearchSuggestionRequest $request): JsonResponse
    {
        $requestData = $request->sanitised();

        return new JsonResponse([
            'data' => $this->searchService->getSuggestions($requestData['title'], $requestData['limit'])
        ]);
    }
}
