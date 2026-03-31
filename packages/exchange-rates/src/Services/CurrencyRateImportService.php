<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response as ResponseStatus;
use Tech\Exchange\Rates\Dto\CurrencyRateDto;
use Http;
use Log;
use Tech\Exchange\Rates\Enums\ExchangeRateType;

final class CurrencyRateImportService
{
    private const string SITE_URL = 'https://www.unicreditbank.ru/post.ucr.getRates.html';
    private const array ALLOWED_API_RATE_TYPES = ['RTL', 'REX', 'RCA', 'CBR'];
    private const int PAGE_SIZE = 500;

    public function __construct(
        private readonly CurrencyRateService $currencyRateService
    ) {
    }

    public function importFromMcsp(): void
    {
        try {
            $results = $this->fetchAllPages();
            $this->processResults($results);
        } catch (Exception $e) {
            Log::error('Import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * @throws ConnectionException
     */
    private function fetchAllPages(): array
    {
        $baseUrl = config('exchange-rates.api_currency_rates');
        $apiUrl = $baseUrl.'?size='.self::PAGE_SIZE;

        Log::info('Fetching all currency rates data from API', ['url' => $apiUrl]);

        $response = Http::withoutVerifying()
            ->withHeader('Accept', 'application/json')
            ->retry(3, 2000)
            ->get($apiUrl);

        if ($response->status() !== ResponseStatus::HTTP_OK) {
            Log::error('Failed to fetch all data', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            return [
                'data' => [],
                'pages' => 0,
                'rate_types' => []
            ];
        }

        $responseData = $response->json();

        if (!isset($responseData['content']) || !is_array($responseData['content'])) {
            Log::error('Invalid response format', ['response' => $responseData]);

            return [
                'data' => [],
                'pages' => 0,
                'rate_types' => []
            ];
        }

        $foundRateTypes = [];
        $data = $this->processContent($responseData['content'], $foundRateTypes);

        Log::info('Successfully fetched all data', [
            'total_items' => count($data),
            'rate_types' => array_keys($foundRateTypes)
        ]);

        return [
            'data' => $data,
            'pages' => 1,
            'rate_types' => $foundRateTypes
        ];
    }

    private function processContent(array $content, array &$rateTypes): array
    {
        return collect($content)
            ->map(function ($item) use (&$rateTypes) {
                try {
                    $rateTypes[$item['rateType']] = true;

                    if (!$this->isAllowedRateType($item['rateType'])) {
                        return null;
                    }

                    $mappedType = ExchangeRateType::mapRateType($item['rateType']);

                    return CurrencyRateDto::fromMcspArray([
                        'currency_debit' => $item['currencyDebit'],
                        'currency_credit' => $item['currencyCredit'],
                        'rate_type' => $mappedType,
                        'buy_rate' => (float) $item['buyRate'],
                        'sell_rate' => (float) $item['sellRate'],
                        'branches' => $item['branches'],
                        'date_from' => $item['dateFrom'],
                        'date_to' => Carbon::parse($item['dateFrom'])
                            ->addDay()
                            ->format('Y-m-d H:i:s'),
                        'id' => $item['id'],
                        'active' => !$item['isDeleted']
                    ])->toArray();
                } catch (Exception $e) {
                    Log::warning('Failed to process item', [
                        'item' => $item,
                        'error' => $e->getMessage()
                    ]);
                    return null;
                }
            })
            ->filter()
            ->all();
    }

    private function isAllowedRateType(string $rateType): bool
    {
        return in_array($rateType, self::ALLOWED_API_RATE_TYPES);
    }

    private function processResults(array $results): void
    {
        if (empty($results['data'])) {
            Log::error('No data processed');
            return;
        }

        $chunks = array_chunk($results['data'], 100);
        $totalResult = ['count_insert' => 0, 'count_update' => 0];

        foreach ($chunks as $chunkIndex => $chunk) {
            $chunkResult = $this->currencyRateService->createOrUpdate($chunk);
            $totalResult['count_insert'] += $chunkResult['count_insert'] ?? 0;
            $totalResult['count_update'] += $chunkResult['count_update'] ?? 0;

            Log::debug("Processed chunk: ".($chunkIndex + 1)." of ".count($chunks));
        }

        $this->currencyRateService->resetCache();

        Log::info('Currency rates imported from MCSP', [
            'total_pages' => $results['pages'],
            'total_items' => count($results['data']),
            'found_rate_types' => array_keys($results['rate_types']),
            'allowed_rate_types' => self::ALLOWED_API_RATE_TYPES,
            'result' => $totalResult
        ]);
    }

    /**
     * @throws ConnectionException
     */
    public function importFromSite(): void
    {
        $res = Http::withHeader('Accept', 'application/json')
            ->withHeader('Content-Type', 'application/x-www-form-urlencoded')
            ->withHeader('CSRFToken', 'wNbq7zwaaVCxt7Fv7Cm3')
            ->asForm()
            ->post(self::SITE_URL);

        if ($res->status() !== ResponseStatus::HTTP_OK) {
            Log::error('Failed to import currency rates from site', [
                'url' => self::SITE_URL,
                'status' => $res->status(),
                'response' => $res->body()
            ]);

            return;
        }

        $jsonData = $res->json();
        if (!is_array($jsonData)) {
            Log::error('Invalid JSON response from site', [
                'url' => self::SITE_URL,
                'response' => $res->body()
            ]);

            return;
        }

        $data = [];

        foreach ($res->json() as $item) {
            $data[] = CurrencyRateDto::fromSiteArray($item)->toArray();
        }

        $res = $this->currencyRateService->createOrUpdate($data);
        $this->currencyRateService->resetCache();

        Log::info('Currency rate imported from site', $res);
    }
}
