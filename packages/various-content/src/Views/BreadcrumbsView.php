<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Http\Request;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Services\NavigationChain\NavigationChain;
use Tech\Various\Content\Services\NavigationChain\NodeChain;

final class BreadcrumbsView extends AbstractView
{
    public function __construct(
        protected NavigationChain $navigationChain
    ) {
    }

    public static function name(): string
    {
        return 'Навигационная цепочка';
    }

    public static function slug(): string
    {
        return 'breadcrumbs';
    }

    public function view(Request $request): void
    {
        $routeParameters = $request->route()?->parameters();

        if ($this->pageBuilder->hide_navigation) {
            return;
        }

        $chain = app(PageBuilderService::class)->getNodesFromLeaf(
            $this->pageBuilder->getKey()
        )?->filter();

        if ($chain === null || $chain->isEmpty()) {
            return;
        }

        $chain = $chain->filter(static fn (PageBuilder $node) => !preg_match('/[\{\}]/', $node->url_pattern))->map(static function (PageBuilder $node) use ($routeParameters) {
            try {
                $routeLink = app(UrlGenerator::class)->route($node->route_name, $routeParameters);
            } catch (RouteNotFoundException $e) {
                $routeLink = '';
            }

            return new NodeChain(
                $node->translation_or_default?->navigation_name ?: $node->translation_or_default?->title,
                $routeLink,
                $node->route_name
            )->removeParams();
        });

        $this->navigationChain->multiAdd($chain->toArray());

        $this->data = [
            'navigation' => $this->navigationChain
        ];

        $this->template = 'various-content::components.breadcrumbs.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [];
    }
}
