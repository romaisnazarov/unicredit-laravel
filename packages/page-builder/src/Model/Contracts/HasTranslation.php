<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Contracts;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

interface HasTranslation
{
    public function translations(): HasMany;

    /**
     * @return Collection<string, ModelTranslation> $collectTranslations
     */
    public function getTranslations(): Collection;

    public function localeField(): string;
}
