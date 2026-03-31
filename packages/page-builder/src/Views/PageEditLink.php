<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Views;

use Illuminate\Http\Request;
use Illuminate\View\Component;
use Illuminate\View\View;

final class PageEditLink extends Component
{
    protected const string LINK_PATTERN = '%s://%s:%s/pages/%s/main';

    public function __construct(
        protected Request $request,
        protected string $pageId,
    ) {
    }

    public function render(): string|View|null
    {
        if (!$this->request::getContext()->getPublicAuthContext()->isLoggedIn()) {
            return null;
        }

        if ((($link = $this->platformLinkEditPage()) && $link === null)) {
            return null;
        }

        return view('page-builder::components.page-edit-link', [
            'page_edit_link' => $link,
            'page_exit_link' => route('editor.exit').'/?redirect_url='.$this->request->fullUrl()
        ]);
    }

    protected function platformLinkEditPage(): ?string
    {
        $availableDomains = config('platform.available_domains');

        if (empty($availableDomains) || $this->request === null) {
            return null;
        }

        $domain = reset($availableDomains);
        $port = config('platform.port');

        return sprintf(self::LINK_PATTERN, $this->request->getScheme(), $domain, $port, $this->pageId);
    }
}
