<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Enums;

enum ExchangeRateType: string
{
    case FOREX = 'forex';
    case CASH = 'cash';

    case ATM = 'atm';
    case CBR = 'cbr';

    public static function isForex(string $type): bool
    {
        return $type === self::FOREX->value;
    }

    public static function isCash(string $type): bool
    {
        return $type === self::CASH->value;
    }

    public static function isAtm(string $type): bool
    {
        return $type === self::ATM->value;
    }

    public static function mapRateType(string $rateType)
    {
        $mapping = [
            'RTL' => ExchangeRateType::FOREX->value,
            'REX' => ExchangeRateType::CASH->value,
            'RCA' => ExchangeRateType::ATM->value,
            'CBR' => ExchangeRateType::CBR->value
        ];

        //todo: добавить null ибо продумать вывод, если нет подходящего типа
        return $mapping[$rateType] ?? ExchangeRateType::FOREX->value;
    }
}
