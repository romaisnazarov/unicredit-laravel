<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Icons\Services\IconService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Services\Coins\CoinService;

class CoinListView extends AbstractView
{
    protected const array DICTIONARY_KEYS = [
        'more_details'
    ];

    public function __construct(
        protected CoinService $coinService,
        protected SiteDictionaryService $dictionaryService,
        private readonly IconService $iconService
    ) {
    }

    public static function name(): string
    {
        return 'Список монет';
    }

    public static function slug(): string
    {
        return 'coins';
    }

    public function view(Request $request): void
    {
        $this->iconService->attachUsedIcons([
            'full-screen',
        ]);

        $this->data = [
            'title' => $this->pageSectionBuilder?->getAttribute('translation_or_default')?->getAttribute('title'),
            'items' => $this->coinService->get(),
            'dictionary' => collect($this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS)),
            'settings' => $this->pageSectionBuilder->translation_or_default?->settings
        ];
        $this->template = 'various-content::components.coins.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [];
    }
}
