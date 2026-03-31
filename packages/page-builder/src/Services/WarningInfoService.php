<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services;

use Illuminate\Support\Facades\Validator;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Filters\WarningInfoFilter;
use Tech\Page\Builder\Repositories\WarningInfoRepository;

final readonly class WarningInfoService
{
    use Cachable;

    private const string CACHE_KEY = 'warning_info';

    public function __construct(
        private WarningInfoRepository $repository
    ) {
    }

    public function findLastCurrent(string $locale, string $siteSectionTypeId, array $showedInfos = []): ?array
    {
        $filter = app()->make(WarningInfoFilter::class, [
            'queryParams' => [
                'active' => true,
                'locales' => [
                    $locale
                ],
                'site_section_types' => [
                    $siteSectionTypeId
                ]
            ]
        ]);

        $showedInfosValidated = [];

        foreach ($showedInfos as $showedInfo) {
            $validator = Validator::make(
                ['uuid' => $showedInfo],
                ['uuid' => 'uuid']
            );

            if (!$validator->fails()) {
                $showedInfosValidated[] = $showedInfo;
            }
        }

        $items =  $this->repository->getByFilter($filter, $showedInfosValidated);
        if ($items->isNotEmpty()) {
            return $items->first()->toArray();
        }

        return null;
    }
}
