<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Dto;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Str;

final readonly class CurrencyRateDto implements Arrayable
{
    public function __construct(
        private string $externalId,
        private string $currencyDebit,
        private string $currencyCredit,
        private string $rateType,
        private int    $unit,
        private float  $buyRate,
        private float  $sellRate,
        private string $branches,
        private Carbon $dateFrom,
        private Carbon $dateTo,
        private bool   $active,
    ) {
    }

    public static function fromMcspArray(array $data): self
    {
        $currencyDebit = mb_trim(mb_strtoupper($data['currency_debit']));
        $currencyCredit = mb_trim(mb_strtoupper($data['currency_credit']));

        $rateType = Str::slug($data['rate_type']);
        $buyRate = (float)$data['buy_rate'];
        $sellRate = (float)$data['sell_rate'];
        $branches = $data['branches'] ?? '';
        $dateFrom = Carbon::parse($data['date_from']);
        $dateTo = Carbon::parse($data['date_to']);
        $externalId = $data['id'];
        $active = $data['active'];

        return new self(
            $externalId,
            $currencyDebit,
            $currencyCredit,
            $rateType,
            1,
            $buyRate,
            $sellRate,
            $branches,
            $dateFrom,
            $dateTo,
            $active,
        );
    }

    public static function fromSiteArray(array $data): self
    {
        $allTypes = ['Forex', 'Cash', 'ATM'];
        $firstType = null;

        foreach (array_keys($data) as $key) {
            if (in_array($key, $allTypes)) {
                $firstType = $key;
                break;
            }
        }

        $currencyDebit = mb_trim(mb_strtoupper($data['Currency1']));
        $currencyCredit = mb_trim(mb_strtoupper($data['Currency']));
        $unit = (int)$data['Unit'];
        $rateType = Str::slug($firstType);
        $buyRate = (float)$data[$firstType]['BUY'] / $unit;
        $sellRate = (float)$data[$firstType]['SELL'] / $unit;
        $branches = null;
        $dateFrom = Carbon::parse($data['Date'].' 00:00:00');
        $dateTo = Carbon::parse($data['Date'].' 23:59:59');

        $externalId = Str::slug(implode('_', [
            $currencyDebit,
            $currencyCredit,
            $rateType,
            $data['Date']
        ]));

        return new self(
            $externalId,
            $currencyDebit,
            $currencyCredit,
            $rateType,
            1,
            $buyRate,
            $sellRate,
            $branches,
            $dateFrom,
            $dateTo,
            true
        );
    }

    public function toArray(): array
    {
        return [
            'external_id' => $this->externalId,
            'currency_debit' => $this->currencyDebit,
            'currency_credit' => $this->currencyCredit,
            'rate_type' => $this->rateType,
            'unit' => $this->unit,
            'buy_rate' => $this->buyRate,
            'sell_rate' => $this->sellRate,
            'branches' => $this->branches,
            'date_from' => $this->dateFrom->format('Y-m-d H:i:s'),
            'date_to' => $this->dateTo->format('Y-m-d H:i:s'),
            'active' => $this->active
        ];
    }
}
