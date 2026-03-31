<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Settings;

use Tech\Page\Builder\Enums\SettingType;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Repositories\SettingRepository;
use Tech\Page\Builder\Services\Settings\Types\AbstractSettingType;
use Tech\Page\Builder\Services\Settings\Types\AttachmentSettingType;
use Tech\MainKernel\Services\CachingDynamicDecorator;

final readonly class SettingService
{
    private const string CACHE_KEY = 'settings';

    public function __construct(
        private SettingRepository $repository
    ) {
    }

    public function getMultiple(array $codes, ?string $locale = null): array
    {
        if ($locale === null) {
            $locale = app()->getLocale();
        }

        $willFindCodes = [];
        $foundCache = [];

        $cache = new CachingDynamicDecorator(
            $this,
            null,
            null,
            self::CACHE_KEY,
            [self::CACHE_KEY, config('cache.custom_tag')]
        );

        foreach ($codes as $code) {
            $cacheKey = sprintf('%s_%s_%s', $locale, self::CACHE_KEY, $code);

            $cachedValue = $cache->getCachedValue($cacheKey);
            if ($cachedValue !== null) {
                $foundCache[$code] = $cachedValue;
                continue;
            }

            $willFindCodes[] = $code;
        }

        if (empty($willFindCodes)) {
            return $foundCache;
        }

        $res = $this->repository->getByCodes($willFindCodes);

        $handlers = $res->map(fn (Setting $item) => $this->makeHandler($item, $locale));

        AttachmentSettingType::getItemsForMemory($handlers);

        /**
         * @var AbstractSettingType $handler
         * */
        foreach ($handlers as $handler) {
            $code = $handler->getCode();
            $value = $handler->getValue();
            $cacheKey = sprintf('%s_%s_%s', $locale, self::CACHE_KEY, $code);

            $cache->setCachedValue($cacheKey, $value);
            $foundCache[$code] = $value;
        }

        return $foundCache;
    }

    public function getValueBySetting(Setting $setting, ?string $locale = null): mixed
    {
        return $this->makeHandler($setting, $locale)->getValue();
    }

    private function makeHandler(Setting $setting, ?string $locale = null): AbstractSettingType
    {
        if ($locale === null) {
            $locale = app()->getLocale();
        }

        /**
         * @var AbstractSettingType $handler
         * */
        $handler = app(SettingType::tryFrom($setting->type)?->class());
        $handler->setSetting($setting)->setLocale($locale);

        return $handler;
    }
}
