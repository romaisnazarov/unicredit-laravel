<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Http\Controllers;

use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\UrlParam;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tech\Atm\Office\Http\Requests\AtmOfficeByFilterRequest;
use Tech\Atm\Office\Http\Requests\AtmOfficeFilterRequest;
use Tech\Atm\Office\Services\AttributeValueService;
use Tech\Atm\Office\Services\LocationService;

class AtmOfficeController
{
    public function __construct(
        protected AttributeValueService $attributeValueService,
        protected LocationService       $locationService,
    ) {
    }

    #[Endpoint(
        '[Atm offices] Получает фильтры для каждого из типов',
        'Получать только один раз при переключении между типами (t). Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы'
    )]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[Header("Accept", "application/json")]
    #[Header("Content-Type", "application/json")]
    #[UrlParam(
        "t",
        "array",
        "Тип. (atms - банкоматы, offices - отделения, available - доступные отделения и банкоматы)",
        required: true,
        example: "t[]=atms&t[]=offices&t[]=available",
        enum: [
            "atms", "offices", "available"
        ]
    )]
    #[\Knuckles\Scribe\Attributes\Response([
        "data" => [
            [
                "name" => "Услуги",
                "values" => [
                    [
                        "name" => "Круглосуточно",
                        "value" => "01978ca3-9af3-7068-8f93-3af19fc936c1",
                    ],
                    [
                        "name" => "NFC",
                        "value" => "01978ca3-c636-7303-ae01-b1bc80a791d3",
                    ],
                    [
                        "name" => "Депозитарий",
                        "value" => "01978ca5-2bb9-71ee-b83f-980e9a507a8f",
                    ],
                ],
            ],
            [
                "name" => "Партнеры",
                "values" => [
                    [
                        "name" => "Райффайзен",
                        "value" => "01985681-c501-72ca-9a80-78b7065b775a",
                        "icons" => [
                            "main" => "svg-challenge",
                            "point" => "svg-cards-delivery",
                        ],
                    ],
                    [
                        "name" => "ВТБ",
                        "value" => "01979c30-2747-70c2-a686-568186cafab2",
                        "icons" => ["main" => "android-button", "point" => "loans"],
                    ],
                    [
                        "name" => "МКБ",
                        "value" => "01985682-7443-73fb-895b-1b70ea746b51",
                        "icons" => ["main" => "svg-app", "point" => "svg-umbrella"],
                    ],
                ],
            ],
        ],
    ], 200, 'В icon будет подставляться название иконки из спрайта')]
    public function filter(AtmOfficeFilterRequest $request): Response
    {
        $type = $request->validated('t');

        return new Response([
            'data' => $this->attributeValueService
                ->withCache(implode('_', $type), ttl: 60 * 10)
                ->filter($type)
        ], ResponseAlias::HTTP_OK);
    }

    #[Endpoint(
        '[Atm offices] Получает точки на карте с доп инфой',
        'Получать при переключении между типами (t), при каждом изменении фильтра (v), при каждом перемещении по карте (с). '.
        'data.*.type: 1 - atms (Банкоматы), 2 - offices (Офисы)'.
        'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы'
    )]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[Header("Accept", "application/json")]
    #[Header("Content-Type", "application/json")]
    #[BodyParam(
        "t",
        "array",
        "Тип. (atms - банкоматы, offices - отделения, available - доступные отделения и банкоматы)",
        required: true,
        example: ["atms", "offices", "available"],// "{\"atms\", \"offices\", \"available\"}",
        enum: [
            "atms", "offices", "available"
        ]
    )]
    #[BodyParam(
        "v",
        "array",
        "Значения (value) из фильтра.",
        required: false,
        example: ["01978ca3-9af3-7068-8f93-3af19fc936c1", "01979c30-2747-70c2-a686-568186cafab2"]
    )]
    #[BodyParam(
        "c",
        "object",
        "Координаты верхней левой точки и нижней правой",
        required: true
    )]
    #[BodyParam("c.tl", "array", "Координаты верхней левой точки", required: true, example: [
        37.193414472491185,
        55.86561235374814
    ])]
    #[BodyParam("c.br", "array", "Координаты нижней правой точки", required: true, example: [
        38.28581116446473,
        55.670153063753176
    ])]
    #[\Knuckles\Scribe\Attributes\Response([
        "data" => [
            [
                "id" => "0197ab0e-181d-71b8-bc29-e2ad9ba9cb7f",
                "name" => "Банкомат ВТБ (ПАО)",
                "address" => "г. Москва, ул. Митинская, д. 36, корп. 2",
                "lat" => 55.847073,
                "lon" => 37.362154,
                "type" => 1,
                "partner" => ["icons" => ["main" => "main-icon-from-sprite", "point" => "point-icon-from-sprite"], "v" => "ВТБ"],
                "tags" => ["t" => "", "v" => ["Снятие", "Внесение", "RUB"]],
                "working_text" => "Пн-Пт: 10:00-20:00, Сб: 10:00-17:00",
                "working_time" => ["t" => "Откроется в 10:00", "s" => "will_open"],
            ], [
                "id" => "0197ab19-9c0d-71cf-8c9e-69c6645b89ee",
                "name" => "Дополнительный офис «Первомайская»",
                "address" => "Первомайская ул., д.77, Москва",
                "lat" => 55.793728,
                "lon" => 37.800712,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Первомайская"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
                "working_time" => ["t" => "Открыто до 19:00", "s" => "open"],
            ],
            [
                "id" => "0197ab19-9c76-73c2-b7fa-cfa608dc71e0",
                "name" => "(обслуживание розничных клиентов временно не осуществляется, сейфы по предв. записи) Головной офис
                ЮниКредит Банка
            ",
                "address" => "Пречистенская набережная, д. 9, Москва",
                "lat" => 55.7373036,
                "lon" => 37.6022125,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Парк Культуры"],
                "tags" => [
                    "t" => "",
                    "v" => ["Юр. лица", "Снятие", "Внесение", "Физ. лица"],
                ],
                "working_time" => ["t" => "Сегодня не работает", "s" => "closed"],
            ],
            [
                "id" => "0197ab19-9e52-73ca-8b6e-9ca71998826c",
                "name" => "Дополнительный офис «Маршала Жукова»",
                "address" => "Маршала Жукова пр-т, д.30, Москва",
                "lat" => 55.776307,
                "lon" => 37.4746358,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Хорошёво"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
            ],
            [
                "id" => "0197ab19-9d1a-7273-b150-990d940a6362",
                "name" => "Дополнительный офис «Алексеевская»",
                "address" => "Проспект Мира, д. 97, Москва",
                "lat" => 55.8094024,
                "lon" => 37.636365,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Алексеевская"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
            ],
            [
                "id" => "0197ab19-9d31-713d-b85d-983e92a8b413",
                "name" => "Дополнительный офис «Аэропорт»",
                "address" => "Ленинградский пр-т, д. 44, Москва",
                "lat" => 55.7947796,
                "lon" => 37.5468331,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Аэропорт, Динамо"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
            ],
            [
                "id" => "0197ab19-9d3c-7048-8628-3ead787c0727",
                "name" => "Дополнительный офис «Большая Грузинская»",
                "address" => "Большая Грузинская ул., д.58-60., Москва",
                "lat" => 55.7716587,
                "lon" => 37.5844566,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Белорусская"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
            ],
            [
                "id" => "0197ab19-9d46-71b4-882c-0397d8b3e247",
                "name" => "Дополнительный офис «Звенигородский»",
                "address" => "Звенигородское ш., д.3А, стр.1, Москва",
                "lat" => 55.763547,
                "lon" => 37.55743,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Улица 1905 года"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Физ. лица"]],
            ],
            [
                "id" => "0197ab19-9d52-7209-99dd-52fbb55e5775",
                "name" => "Дополнительный офис «Казачий»",
                "address" => "1-й Казачий переулок, д. 9/1, Москва",
                "lat" => 55.7347337,
                "lon" => 37.6216248,
                "type" => 2,
                "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Полянка"],
                "tags" => ["t" => "", "v" => ["Юр. лица", "Снятие", "Внесение"]],
            ]
        ],
    ], 200, 'В icon будет подставляться название иконки из спрайта')]
    public function byFilter(AtmOfficeByFilterRequest $request): Response
    {
        $locale = app()->getLocale();

        return new Response([
            'data' => $this->locationService->getByFilter($request->validated(), $locale)
        ], ResponseAlias::HTTP_OK);
    }

    #[Endpoint(
        '[Atm offices] Получает детальную информацию точки',
        'Запришвать при клике на детальную карточку в списке и на карте для вывода детальной информации.  '.
        'data.type: 1 - atms (Банкоматы), 2 - offices (Офисы). '.
        'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы'
    )]
    #[UrlParam("uuid", "string", "id элемента из списка точек на карте", true)]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[Header("Accept", "application/json")]
    #[Header("Content-Type", "application/json")]
    #[\Knuckles\Scribe\Attributes\Response([
        "data" => [
            "id" => "0197ab0e-181d-71b8-bc29-e2ad9ba9cb7f",
            "name" => "Банкомат ВТБ (ПАО)",
            "address" => "г. Москва, ул. Митинская, д. 36, корп. 2",
            "description" => "ДО «Митино» (г. Москва)
                Внутри отделения",
            "lat" => 55.847073,
            "lon" => 37.362154,
            "type" => 1,
            "partner" => ["icons" => ["main" => "main-icon-from-sprite", "point" => "point-icon-from-sprite"], "v" => "ВТБ"],
            "underground" => ["colors" => ["#ffffff", "#000000", "#fff000"], "v" => "Улица 1905 года"],
            "services" => ["t" => "Услуги", "v" => ["Депозитарий", "NFC"]],
            "currency" => ["t" => "Валюты", "v" => ["Рубли"]],
            "working_text" => "Пн-Пт: 10:00-20:00, Сб: 10:00-17:00",
            "working_time" => ["t" => "Откроется в 10:00", "s" => "will_open"],
            "schedule" => [
                [
                    "label" => "Касса для юридических лиц",
                    "parts" => ["Пн-Чт: 10:30-17:00", "Пт: 10:30-16:00"],
                ],
                [
                    "label" => "Касса",
                    "parts" => ["Пн-Чт: 10:30-18:00", "Пт: 10:30-17:00"]],
                [
                    "label" => "Обслуживание юридических лиц",
                    "parts" => ["Пн-Чт: 10:00-19:00", "Пт: 10:00-18:00"],
                ],
                [
                    "label" => "Обслуживание физических лиц",
                    "parts" => ["Пн-Чт: 10:00-19:00", "Пт: 10:00-18:00"],
                ],
                [
                    "label" => "Депозитарий",
                    "parts" => ["Пн-Чт: 10:00-19:00", "Пт: 10:00-18:00"],
                ],
            ]
        ],
    ])]
    public function show(string $uuid): Response
    {
        $res = $this->locationService->detail($uuid);

        if ($res === null) {
            throw new NotFoundHttpException();
        }

        return new Response([
            'data' => $res
        ], ResponseAlias::HTTP_OK);
    }
}
