<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use My\Module\Nestedset\Collection;
use Psr\SimpleCache\InvalidArgumentException;
use Tech\Page\Builder\Services\PageBuilderService;

class PageTreeController extends Controller
{
    public function __construct(
        protected PageBuilderService $pageBuilderService
    ) {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function tree(): Collection
    {
        return $this->pageBuilderService->getTreeForPlatform();
    }

    public function move(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => 'required|uuid',
            'parent_id' => 'nullable|uuid'
        ]);

        return response()->json([
            'success' => $this->pageBuilderService->moveNodeTree($data['id'], $data['parent_id'] ?? null)
        ]);
    }
}
