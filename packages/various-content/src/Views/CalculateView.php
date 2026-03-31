<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;

final class CalculateView extends AbstractView
{
    public static function name(): string
    {
        return 'Калькулятор';
    }

    public static function slug(): string
    {
        return 'calculate';
    }

    public function view(Request $request): void
    {
        $this->template = 'various-content::components.calculate.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [];
    }
}
