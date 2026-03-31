<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Controllers\Platform\Api;

use Exception;
use Illuminate\Http\Request;
use Orchid\Platform\Http\Controllers\SortableController as BaseSortableController;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;

class SortableController extends BaseSortableController
{
    /**
     * @throws Exception
     */
    public function saveSortOrder(Request $request): void
    {
        $classModel = $request->input('model');

        abort_unless(class_exists($classModel), 400);

        if ($classModel === PageSectionBuilder::class) {
            $items = $request->collect('items');
            $repository = app(PageSectionBuilderRepository::class);
            $repository->updateSortOrder($items);
        }

        parent::saveSortOrder($request);
    }
}
