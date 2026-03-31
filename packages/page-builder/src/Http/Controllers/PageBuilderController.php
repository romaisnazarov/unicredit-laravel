<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\SimpleCache\InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tech\MainKernel\Http\Controllers\Controller;
use Tech\Page\Builder\Enums\TechnicalPage;
use Tech\Page\Builder\Services\Builder\Builder;
use Tech\Page\Builder\Services\PageBuilderService;
use Log;

final class PageBuilderController extends Controller
{
    public function __construct(
        protected Builder            $builder,
        protected PageBuilderService $pageBuilderService
    ) {
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws InvalidArgumentException
     */
    public function index(Request $request): View|RedirectResponse
    {
        $pageId = $request->route()?->bindingFieldFor('page_id');

        if (!$pageId) {
            abort(404);
        }

        $page = $this->pageBuilderService->withCache()->findById($pageId);

        if (!$page) {
            abort(404);
        }

        $redirectPage = $this->pageBuilderService->getRedirectPage($page);

        if ($redirectPage) {
            return redirect()->route($redirectPage->route_name, status: 301);
        }

        return $this->builder->setRequest($request)->setPageBuilder($page)->run();
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws InvalidArgumentException
     */
    public function preview(string $pageId, Request $request): View
    {
        if (!$pageId) {
            abort(404);
        }

        $page = $this->pageBuilderService->findVersionById($pageId);

        if (!$page) {
            abort(404);
        }

        return $this->builder->setRequest($request)->setPageBuilder($page)->run();
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws InvalidArgumentException
     */
    public function error(Request $request, int $code): View
    {
        $pageId = match ($code) {
            Response::HTTP_NOT_FOUND => TechnicalPage::NOT_FOUND->value,
            Response::HTTP_INTERNAL_SERVER_ERROR => TechnicalPage::INTERNAL_ERROR->value,
        };

        $page = $this->pageBuilderService->withCache()->findById($pageId);

        if (!$page) {
            Log::error('Error page 404 not found', [
                'error_page_id' => $pageId,
            ]);
            throw HttpException::fromStatusCode(500, 'Внутренняя ошибка!');
        }

        request()->route()?->setBindingFields([
            'page_id' => $page->id
        ]);

        return $this->builder->setRequest($request)->setPageBuilder($page)->run();
    }

    public function exitEditMode(Request $request)
    {
        $redirectUrl = $request->query->get('redirect_url', null);

        $redirectUrlParsed = parse_url($redirectUrl);

        $redirectUrlRestored = $redirectUrlParsed['scheme'].'://'.$redirectUrlParsed['host'].$redirectUrlParsed['path'];
        return redirect($redirectUrlRestored)->withoutCookie('tt');
    }
}
