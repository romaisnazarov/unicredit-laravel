<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\Response;
use Knuckles\Scribe\Attributes\ResponseFromFile;
use Knuckles\Scribe\Attributes\UrlParam;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tech\Exchange\Rates\Http\Downloader\CsvDownloadHandler;
use Tech\Exchange\Rates\Http\Downloader\Downloader;
use Tech\Exchange\Rates\Http\Downloader\XlsxDownloadHandler;
use Tech\Exchange\Rates\Http\Requests\CurrencyRateChartRequest;
use Tech\Exchange\Rates\Http\Requests\CurrencyRateIndexRequest;
use Tech\Exchange\Rates\Http\Resources\CurrencyRateChartResource;
use Tech\Exchange\Rates\Http\Resources\CurrencyRateResource;
use Tech\Exchange\Rates\Services\CurrencyRateService;

final class ExchangeRateController extends Controller
{
    public function __construct(
        private readonly CurrencyRateService $currencyRateService
    ) {
    }

    /**
     * @throws BindingResolutionException
     */
    #[Endpoint('Получает список пар валют по типу', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("date", "date", "Дата", required: false, example: "2025-03-06")]
    #[UrlParam("currency", "string", "Валюта", required: false, example: "USD")]
    #[Response([
        'data' => [
            [
                "unit" => 1,
                "currency_debit" => "AUD",
                "currency_credit" => "RUB",
                "buy_rate" => 15.15,
                "sell_rate" => 57.46,
                "rate_type" => "forex",
                "date_from" => "2025-03-06 00:00:00",
                "date_to" => "2025-03-06 23:59:59"
            ],
            [
                "unit" => 1,
                "currency_debit" => "CAD",
                "currency_credit" => "RUB",
                "buy_rate" => 16.31,
                "sell_rate" => 63.13,
                "rate_type" => "forex",
                "date_from" => "2025-03-06 00:00:00",
                "date_to" => "2025-03-06 23:59:59"
            ]
        ]
    ])]
    public function index(CurrencyRateIndexRequest $request): AnonymousResourceCollection
    {
        $rates = $this->currencyRateService->withCache()->getLastRatesByFilter($request->validated());

        return CurrencyRateResource::collection($rates);
    }

    /**
     * @throws BindingResolutionException
     */
    #[Endpoint('(CSV) Скачивает список пар валют по типу', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("date", "date", "Дата", required: false, example: "2025-03-06")]
    #[UrlParam("currency", "string", "Валюта", required: false, example: "USD")]
    #[ResponseFromFile('storage/responses/rates_cash_2025-03-18.csv')]
    public function indexCsv(CurrencyRateIndexRequest $request): StreamedResponse
    {
        $rates = $this->currencyRateService->withCache()->getLastRatesByFilter($request->validated());

        $filename = sprintf('rates_%s_%s.csv', $request->get('type'), $request->get('date'));

        return new Downloader(new CsvDownloadHandler($filename, $rates))->stream();
    }

    /**
     * @throws BindingResolutionException
     */
    #[Endpoint('(XLSX) Скачивает список пар валют по типу, формат', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("date", "date", "Дата", required: false, example: "2025-03-06")]
    #[UrlParam("currency", "string", "Валюта", required: false, example: "USD")]
    #[ResponseFromFile('storage/responses/rates_cash_2025-03-18.xlsx')]
    public function indexXlsx(CurrencyRateIndexRequest $request): StreamedResponse
    {
        $rates = $this->currencyRateService->withCache()->getLastRatesByFilter($request->validated());
        $filename = sprintf('rates_%s_%s.xlsx', $request->get('type'), $request->get('date'));

        return new Downloader(new XlsxDownloadHandler($filename, $rates))->stream();
    }

    #[Endpoint('Получает цены по паре валют сгрппированые по дням', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("currency_debit", "string", "Валюта 1", required: true, example: "USD")]
    #[UrlParam("currency_credit", "string", "Валюта 2", required: true, example: "RUB")]
    #[UrlParam("date_from", "date", "Дата начальная (если не задана, то из текущей даты вычтется 7 дней)", required: false, example: "2025-03-06")]
    #[UrlParam("date_from", "date", "Дата конечная (если не задана, те берется текущая)", required: false, example: "2025-03-08")]
    #[Response([
        'data' => [
            [
                "currency_debit" => "USD",
                "currency_credit" => "RUB",
                "buy_rate" => 15.15,
                "sell_rate" => 57.46,
                "date" => "2025-03-07"
            ],
            [
                "currency_debit" => "USD",
                "currency_credit" => "RUB",
                "buy_rate" => 16.31,
                "sell_rate" => 63.13,
                "date_from" => "2025-03-06"
            ]
        ]
    ])]
    public function chart(CurrencyRateChartRequest $request): AnonymousResourceCollection
    {
        return CurrencyRateChartResource::collection(
            $this->currencyRateService->withCache()->toChart(
                $request->validated('type'),
                $request->validated('currency_debit'),
                $request->validated('currency_credit'),
                $request->validated('date_from'),
                $request->validated('date_to')
            )
        );
    }

    #[Endpoint('(CSV) Скачивает цены по паре валют сгруппированые по дням', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("currency_debit", "string", "Валюта 1", required: true, example: "USD")]
    #[UrlParam("currency_credit", "string", "Валюта 2", required: true, example: "RUB")]
    #[UrlParam("date_from", "date", "Дата начальная (если не задана, то из текущей даты вычтется 7 дней)", required: false, example: "2025-03-06")]
    #[UrlParam("date_from", "date", "Дата конечная (если не задана, те берется текущая)", required: false, example: "2025-03-08")]
    #[ResponseFromFile('storage/responses/rates_detail_cash_USD_RUB_2025-03-10_2025-03-18.csv')]
    public function chartCsv(CurrencyRateChartRequest $request): StreamedResponse
    {
        $chartRates = $this->currencyRateService->withCache()->toChart(
            $request->validated('type'),
            $request->validated('currency_debit'),
            $request->validated('currency_credit'),
            $request->validated('date_from'),
            $request->validated('date_to')
        );

        $filename = sprintf('rates_detail_%s.csv', implode('_', [
            $request->get('type'),
            $request->get('currency_debit'),
            $request->get('currency_credit'),
            $request->get('date_from'),
            $request->get('date_to'),
        ]));

        return new Downloader(new CsvDownloadHandler($filename, $chartRates))->stream();
    }

    #[Endpoint('(XLSX) Скачивает цены по паре валют сгруппированые по дням', 'Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы')]
    #[Header("locale", "ru")]
    #[Header("X-CSRF-TOKEN", "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1")]
    #[UrlParam("type", "string", "Тип", required: true, example: "cash")]
    #[UrlParam("currency_debit", "string", "Валюта 1", required: true, example: "USD")]
    #[UrlParam("currency_credit", "string", "Валюта 2", required: true, example: "RUB")]
    #[UrlParam("date_from", "date", "Дата начальная (если не задана, то из текущей даты вычтется 7 дней)", required: false, example: "2025-03-06")]
    #[UrlParam("date_from", "date", "Дата конечная (если не задана, те берется текущая)", required: false, example: "2025-03-08")]
    #[ResponseFromFile('storage/responses/rates_detail_cash_USD_RUB_2025-03-10_2025-03-18.xlsx')]
    public function chartXlsx(CurrencyRateChartRequest $request): StreamedResponse
    {
        $chartRates = $this->currencyRateService->withCache()->toChart(
            $request->validated('type'),
            $request->validated('currency_debit'),
            $request->validated('currency_credit'),
            $request->validated('date_from'),
            $request->validated('date_to')
        );

        $filename = sprintf('rates_detail_%s.xlsx', implode('_', [
            $request->get('type'),
            $request->get('currency_debit'),
            $request->get('currency_credit'),
            $request->get('date_from'),
            $request->get('date_to'),
        ]));

        return new Downloader(new XlsxDownloadHandler($filename, $chartRates))->stream();
    }
}
