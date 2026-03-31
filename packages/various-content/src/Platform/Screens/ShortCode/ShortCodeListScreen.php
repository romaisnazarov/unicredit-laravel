<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\ShortCode;

use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Various\Content\Platform\Layouts\ShortCode\ShortCodeListLayout;
use Tech\Various\Content\Repositories\ShortCode\ShortCodeRepository;

final class ShortCodeListScreen extends Screen
{
    public function __construct(
        protected ShortCodeRepository $shortCodeRepository,
    ) {
    }

    public function query(): array
    {
        return [
            'items' => $this->shortCodeRepository->platformPaginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Список шорт-кодов';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.short_code.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
            ShortCodeListLayout::class
        ];
    }
}
