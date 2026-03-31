<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Tech\Various\Content\Http\Requests\NewsListRequest;
use Tech\Various\Content\Http\Resources\NewsListResource;
use Tech\Various\Content\Http\Resources\NewsTagResource;
use Tech\Various\Content\Services\News\NewsSearchService;
use Tech\Various\Content\Services\News\NewsService;

final class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService       $newsService,
        private readonly NewsSearchService $searchService,
    ) {
    }

    #[Endpoint('Список новостей', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[UrlParam("title", "string", "Заголовок (поиск)", required: false, example: "Страхование")]
    #[UrlParam("tags", "string", "Теги", required: false, example: '["9e664eb2-fbc3-4827-9cc7-455f79b7c294", "9e6e1778-8139-46af-be2f-5f8c889c4480"]')]
    #[UrlParam("date_from", "date", "Дата от", required: false, example: "2025-03-06")]
    #[UrlParam("date_to", "date", "Дата до", required: false, example: "2025-03-08")]
    #[UrlParam("per_page", "int", "Количество элементов на странице", required: false, example: "15")]
    #[UrlParam("page", "int", "Номер страницы", required: false, example: "1")]
    #[UrlParam("active", "boolean", "Активность", required: false, example: "true")]
    #[UrlParam("with_attachments", "boolean", "С изображениями?", required: false, example: "false")]
    #[Response([
        "data" => [
            [
                "title" => "Страхование «Лучшее — детям!»",
                "tags" => [
                    [
                        "id" => "9e664eb2-fbc3-4827-9cc7-455f79b7c294",
                        "title" => "Продукты банка",
                        "color" => "tag_green"
                    ]
                ],
                "date" => "08.09.2024",
                "link" => "/ru/o-nas/novosti/strahovanie-luchshee-detyam"
            ],
            [
                "title" => "График работы филиалов, дополнительных офисов и Информационного центра ЮниКредит Банка с 28 декабря 2024 г. по 8 января 2025 г.",
                "tags" => [
                    [
                        "id" => "9e6e1778-8139-46af-be2f-5f8c889c4480",
                        "title" => "Уведомление",
                        "color" => "tag_red"
                    ]
                ],
                "date" => "03.03.2025",
                "link" => "/ru/o-nas/novosti/grafik-raboty-filialov-dopolnitel-nyh-ofisov-i-informatsionnogo-tsentra-yunikredit-banka-s-28-dekabrya-2024-g-po-8-yanvarya-2025-g"
            ]
        ],
        "links" => [
            "first" => "/api/v1/news?page=1",
            "last" => "/api/v1/news?page=3",
            "prev" => null,
            "next" => "/api/v1/news?page=2"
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
                    "url" => "/api/v1/news?page=1",
                    "label" => "1",
                    "active" => true
                ],
                [
                    "url" => "/api/v1/news?page=2",
                    "label" => "2",
                    "active" => false
                ],
                [
                    "url" => "/api/v1/news?page=3",
                    "label" => "3",
                    "active" => false
                ],
                [
                    "url" => "/api/v1/news?page=2",
                    "label" => "pagination.next",
                    "active" => false
                ]
            ],
            "path" => "/api/v1/news",
            "per_page" => 2,
            "to" => 2,
            "total" => 6
        ]
    ])]
    public function index(NewsListRequest $request): AnonymousResourceCollection
    {
        $requestDataForFilter = $request->sanitised();
        $searchResult = $this->searchService->search($requestDataForFilter);

        if (empty($searchResult)) {
            $result = $this->newsService
                ->withCache()
                ->getByFilterPaginate($requestDataForFilter, $requestDataForFilter['per_page']);
        } else {
            $result = $this->newsService
                ->withCache()
                ->getSearchPaginate($searchResult, $requestDataForFilter['per_page'], $requestDataForFilter['page']);
        }

        return NewsListResource::collection($result);
    }

    #[Endpoint('Список тегов для новостей', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header('locale', 'ru')]
    #[Header('X-CSRF-TOKEN', 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1')]
    #[Response([
        "data" => [
            [
                "id" => "9e664eb2-fbc3-4827-9cc7-455f79b7c294",
                "title" => "Продукты банка",
                "color" => "tag_green"
            ],
            [
                "id" => "9e6e1778-8139-46af-be2f-5f8c889c4480",
                "title" => "Уведомление",
                "color" => "tag_red"
            ]
        ]
    ])]
    public function tags(): AnonymousResourceCollection
    {
        $result = $this->newsService
            ->withCache()
            ->getTags();

        return NewsTagResource::collection($result);
    }
}
