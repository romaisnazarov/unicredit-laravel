<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Layout;
use Orchid\Screen\Screen;
use Tech\Page\Builder\Exceptions\ComponentViewException;
use Tech\Various\Content\Models\Information\InformationItem;

abstract class AbstractType
{
    protected ?InformationItem $item = null;
    protected ?Screen $screen = null;

    public function setItem(?InformationItem $item): self
    {
        $this->item = $item;
        return $this;
    }

    abstract public function getPlatformLayout(): Layout|array|null;

    abstract public function previewContentPlatform(): string;

    abstract public function getView(): ViewTypeDto;

    /**
     * @throws ComponentViewException
     */
    protected function fail(): void
    {
        throw new ComponentViewException();
    }
}
