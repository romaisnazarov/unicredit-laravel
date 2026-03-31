<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

interface SectionSettingsContract
{
    public function isHidden(): bool;

    public function headRowClasses(): string;
}
