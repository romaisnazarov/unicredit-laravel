<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Page\Builder\Services\WarningInfoService;

readonly class CookieService
{
    public function __construct(
        private WarningInfoService    $warningInfoService,
        private SiteDictionaryService $siteDictionaryService,
    ) {
    }

    /**
     * Метод для установки значения формы принятия куки
     */
    public function setCookieAnswer(array $page, Request $request): array
    {
        $page['cookie_data']['show_cookie'] = false;

        $cookieAnswer = $request->cookie('cookie_answer') ?? $_COOKIE['cookie_answer'] ?? null;

        if ($cookieAnswer === null) {
            $page['cookie_data'] = $this->siteDictionaryService->getMapByCodes(['cookie_text', 'cookie_button']);
            $page['cookie_data']['show_cookie'] = true;
        }

        return $page;
    }

    /**
     * Метод установки значений показанных уведомлений/варнингов в куки
     */
    public function setWarningAndCookie(string $locale, string $siteSectionTypeId, Request $request): array|null
    {
        $warningInfoClosed = $request->cookie('warning_info_closed') ?? $_COOKIE['warning_info_closed'] ?? null;
        $warningInfoShowed = $request->cookie('warning_info_showed') ?? $_COOKIE['warning_info_showed'] ?? null;
        $warningInfoArray = $warningInfoShowed ? explode(',', $warningInfoShowed) : [];
        $warningInfoArray = !in_array($warningInfoClosed, $warningInfoArray) ? array_merge($warningInfoArray, [$warningInfoClosed]) : $warningInfoArray;

        $warning = $this->warningInfoService->withCache()->findLastCurrent($locale, $siteSectionTypeId, $warningInfoArray);
        $warningInfoShowed = $warningInfoShowed ? implode(',', $warningInfoArray) : $warningInfoClosed;
        $cookieAnswer = $request->cookie('cookie_answer') ?? $_COOKIE['cookie_answer'] ?? null;

        if ($cookieAnswer) {
            Cookie::queue('warning_info_showed', $warningInfoShowed, 525600);
            Cookie::unqueue('warning_info_closed');
        }

        return $warning;
    }
}
