<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Partners;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Various\Content\Enums\AttachmentType;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Repositories\PartnerRepository;

final class PartnerEditScreen extends Screen
{
    public ?Partner $item = null;

    public function __construct(
        protected PartnerRepository $repository,
        private PermissionService   $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(Partner $item = null): iterable
    {
        return [
            'item' => $item?->loadMissing('translation'),
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->icon('bs.check-circle')
                ->method('save')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::tabs([
                'Основное' => new class () extends Rows {
                    protected function fields(): iterable
                    {
                        return [
                            Input::make('item.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),
                            Input::make('item.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок')),

                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500),

                            Relation::make('item.sections.')
                                ->fromModel(PageSectionBuilder::class, 'type', 'id')
                                ->allowEmpty()
                                ->multiple()
                                ->displayAppend('full_title')
                                ->title('Секции'),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),

                            Upload::make('item.translation.attachments')
                                ->groups(AttachmentType::PARTNER->value)
                                ->title(__('Логотип'))
                                ->maxFiles(1),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
                        ];
                    }
                }
            ])
        ];
    }

    public function save(Partner $item, Request $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item');

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id
            ),
            function () use ($item, $itemData) {
                $item = $this->repository->saveFromPlatform($item, $itemData);
                if ($item->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.partners.edit', ['item' => $item->id]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
