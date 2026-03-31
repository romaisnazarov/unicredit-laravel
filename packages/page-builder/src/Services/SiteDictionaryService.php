<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services;

use Tech\Page\Builder\Repositories\SiteDictionaryRepository;

final class SiteDictionaryService
{
    public function __construct(
        private SiteDictionaryRepository $repository
    ) {
    }

    public function getMapByCodes(array $codes): array
    {
        $res = $this->repository->getByCodes($codes);
        if ($res->isEmpty()) {
            return [];
        }

        return $res->pluck('translation_or_default.text', 'code')->toArray();
    }
}
