<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | API для загрузки курсов валют
    |--------------------------------------------------------------------------
    |
    */

    'api_currency_rates' => env('API_CURRENCY_RATES'),

    /*
    |--------------------------------------------------------------------------
    | Иконки для страницы
    |--------------------------------------------------------------------------
    |
    */

    'icons' => [
        'flag-AUD',
        'flag-AUS',
        'flag-BAM',
        'flag-BEL',
        'flag-BGN',
        'flag-CAD',
        'flag-CHF',
        'flag-CNY',
        'flag-CZK',
        'flag-DKK',
        'flag-ESP',
        'flag-EUR',
        'flag-FIN',
        'flag-FRA',
        'flag-GBP',
        'flag-GER',
        'flag-GRE',
        'flag-HKD',
        'flag-HRK',
        'flag-HUF',
        'flag-JPY',
        'flag-NOK',
        'flag-NZD',
        'flag-PLN',
        'flag-RON',
        'flag-RSD',
        'flag-RUR',
        'flag-SEK',
        'flag-SGD',
        'flag-TRY',
        'flag-USD',
        'flag-ZAR',
    ],

    /*
    |--------------------------------------------------------------------------
    | Словарь
    |--------------------------------------------------------------------------
    |
    */

    'dictionary_keys' => [
        'exchange_rates',
        'purchase',
        'sale',
        'currency',
        'unit',
        'currency_rates_archive_saves_text',
        'back_list_currencies',
        'export_csv',
        'export_xlsx',
        'search_by_rate',
        'find',
        'data_is_current',
        'rates_not_found',
        'rates_loading_error',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exchange Rate Import Schedule
    |--------------------------------------------------------------------------
    |
    | Настройка времени выполнения задачи импорта курсов валют.
    | Формат:
    |   - Предустановленные значения: 'everyMinute', 'hourly', 'daily', 'weekly', 'monthly'
    |   - Cron expression для более сложного расписания
    | По умолчанию: каждую минуту
    |
    | Примеры:
    |   EXCHANGE_RATES_SCHEDULER_IMPORT=everyMinute       - каждую минуту
    |   EXCHANGE_RATES_SCHEDULER_IMPORT=hourly            - каждый час
    |   EXCHANGE_RATES_SCHEDULER_IMPORT=daily             - каждый день в 00:00
    |   EXCHANGE_RATES_SCHEDULER_IMPORT="0 0 * * *"       - каждый день в 00:00 (cron)
    |   EXCHANGE_RATES_SCHEDULER_IMPORT="0 0,12 * * *"    - дважды в день в 00:00 и 12:00 (cron)
    |
    */
    'scheduler_import' => env('EXCHANGE_RATES_SCHEDULER_IMPORT', 'everyMinute'),
];
