<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Attributes;

use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Services\AttributeService;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\MainKernel\Enums\Language;

class AttributeListScreen extends Screen
{
    public function __construct(
        protected AttributeService $attributeService,
        protected Toast            $toast,
    ) {
    }

    public function name(): ?string
    {
        return __('Атрибуты');
    }

    public function query(): iterable
    {
        return [
            'attributes' => $this->attributeService->platformPagination()
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.atm-office.attribute.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        $editTitle = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? __('Edit') : 'Просмотр';
        $editIcon = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

        return [
            Layout::table('attributes', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (Attribute $model) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('Edit'))
                                ->name($editTitle)
                                ->icon($editIcon)
                                ->route('platform.systems.atm-office.attribute.edit', ['attribute' => $model->getKey()]),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'attribute' => $model->getKey(),
                                ])->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),
                        ])),
                TD::make('code', __('Символьный код')),
                ...array_map(static fn (Language $lang) => TD::make($lang->value.'.name', __($lang->name()))->render(static fn (Attribute $model) => $model->getTranslations()->keyBy('locale')->get($lang->value)->getAttribute('name')), Language::cases()),
            ]),
        ];
    }

    public function remove(Attribute $attribute): void
    {
        if ($this->attributeService->deleteByModel($attribute)) {
            $this->toast->success('Запись удалена!');
            return;
        }

        $this->toast->error('Ошибка удаления!');
    }
}
