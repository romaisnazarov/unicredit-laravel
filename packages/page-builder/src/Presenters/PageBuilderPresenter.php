<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Presenters;

use Tech\MainKernel\Presenters\BasePresenter;

class PageBuilderPresenter extends BasePresenter
{
    public function label(): string
    {
        return "Страницы";
    }

    public function title(): string
    {
        return $this->getTitle();
    }

    public function subTitle(): string
    {
        $url = $this->entity->url_pattern ?? '';
        return $url ? "URL: {$url}" : '';
    }

    public function url(): string
    {
        return route('platform.systems.pages.main', [
            'page' => $this->entity->id,
        ]);
    }

    protected function getTitle(): string
    {
        $this->ensureLoaded('tod');

        return $this->entity->tod?->admin_title
            ?? $this->entity->tod?->title
            ?? '';
    }
}
