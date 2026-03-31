<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Settings;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Page\Builder\Enums\SettingType;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Repositories\SettingRepository;
use Tech\Page\Builder\Services\Settings\Types\AbstractSettingType;

final class SettingEditScreen extends Screen
{
    public ?Setting $item = null;
    public ?AbstractSettingType $handler = null;

    public function __construct(
        protected SettingRepository $repository,
        private PermissionService   $permissionService,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(Setting $item): iterable
    {
        $item->load('translations');
        $item->setAttribute('translations_group', $item->translations->keyBy('locale'));
        return [
            'item' => $item,
            'handler' => app(SettingType::tryFrom($item->getAttribute('type'))?->class())
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Настройки';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            ...$this->handler->platformLayouts()
        ];
    }


    public function save(Request $request, Setting $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->except(['translations_group'])->toArray();
        $translationGroups = $request->collect('item')->get('translations_group');

        $this->repository->saveFromPlatform($item, $itemData, $translationGroups);

        Toast::info(__('Данные успешно сохранены'));

        return null;
    }
}
