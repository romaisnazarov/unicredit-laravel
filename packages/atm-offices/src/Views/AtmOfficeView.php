<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Views;

use Illuminate\Http\Request;
use Tech\Icons\Services\IconService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;

class AtmOfficeView extends AbstractView
{
    public function __construct(
        protected IconService $iconService,
        protected SiteDictionaryService $dictionaryService
    ) {
    }

    public static function name(): string
    {
        return 'Офисы и банкоматы';
    }

    public static function slug(): string
    {
        return 'atm-office';
    }

    public function view(Request $request): void
    {
        $this->iconService->attachUsedIcons(config('atm-offices.icons'));
        $dictionary = $this->dictionaryService->getMapByCodes(config('atm-offices.dictionary_keys'));

        $yandexMapApiKey = config('atm-offices.yandex_map.api_key');
        $yandexGeocoderApiKey = config('atm-offices.yandex_geocoder.api_key');

        $lang = str_replace('_', '-', app()->getLocale());
        $yandexLocale = match ($lang) {
            'ru' => 'ru_RU',
            'en' => 'en_EN',
        };

        $this->data = [
            'dictionary' => $dictionary,
            'yandex_map_api_key' => $yandexMapApiKey,
            'yandex_geocoder_api_key' => $yandexGeocoderApiKey,
            'yandex_locale' => $yandexLocale,
        ];

        $this->template = 'atm-offices::components.atm-office.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
        ];
    }
}
