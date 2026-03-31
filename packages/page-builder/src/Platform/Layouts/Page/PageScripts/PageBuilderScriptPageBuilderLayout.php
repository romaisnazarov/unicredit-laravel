<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Layouts\Page\PageScripts;

use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;

class PageBuilderScriptPageBuilderLayout extends Rows
{
    public function __construct(
        protected PageBuilderRepository $pageBuilderRepository
    ) {
    }

    protected function fields(): iterable
    {
        return [
            Select::make('script.page_builder_id')
                ->title('Страница')
                ->options($this->pageBuilderRepository->getAll()->pluck('translation_or_default.title', 'id'))
                ->empty('Не указана')
        ];
    }
}
