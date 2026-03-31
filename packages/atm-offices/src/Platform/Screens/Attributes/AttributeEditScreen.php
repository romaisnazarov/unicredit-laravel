<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Attributes;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Enums\AttributeTypeEnum;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Services\Attributes\Types\AttributeType;
use Tech\Atm\Office\Services\Attributes\Types\AttributeTypeRegistry;
use Tech\Atm\Office\Services\AttributeService;
use Tech\Atm\Office\Services\AttributeValueService;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\MainKernel\Enums\Language;

class AttributeEditScreen extends Screen
{
    public ?Attribute $attribute = null;
    public ?AttributeType $type = null;

    public function __construct(
        protected AttributeService         $attributeService,
        protected AttributeValueService    $attributeValueService,
        protected Redirector               $redirector,
        protected Toast                    $toast,
        private readonly PermissionService $permissionService,
    ) {
    }

    public function name(): ?string
    {
        return __('Создание атрибута');
    }

    public function query(Attribute $attribute): iterable
    {
        $attribute->loadMissing('translations');
        $attribute->setAttribute('translations_group', $attribute->getTranslations()->keyBy($attribute->localeField()));

        $attributeValues = $attribute?->exists
            ? $this->attributeValueService->getByAttribute($attribute->getKey())
            : new Collection();

        $attributeValues = $attributeValues->sortBy('sort');

        return [
            'attribute' => $attribute,
            'attribute_values' => $attributeValues,
            'type' => AttributeTypeRegistry::make($attribute->getAttribute('type')),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить значение')
                ->type(Color::SUCCESS)
                ->icon('bs.window')
                ->modalTitle('Добавление значения')
                ->modal('valueAttribute')
                ->method('saveValueAttribute')
                ->canSee(
                    $this->attribute?->exists &&
                    $this->attribute?->exists ? Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value) :
                        Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value)
                ),
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->method('save')
                ->canSee($this->attribute?->exists ? Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value) :
                    Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value))
        ];
    }

    public function layout(): iterable
    {
        $editTitle = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? __('Edit') : 'Просмотр';
        $editIcon = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

        return [
            $this->type->platformModalEditValue(),

            Layout::columns([
                Layout::blank([
                    Layout::rows([
                        Group::make([
                            Input::make('attribute.code')
                                ->title('Символьный код')
                                ->required(),
                            Select::make('attribute.type')
                                ->title('Тип')
                                ->disabled($this->attribute?->exists)
                                ->options(collect(AttributeTypeEnum::cases())
                                    ->mapWithKeys(static fn (AttributeTypeEnum $type) => [$type->value => $type->name]))
                        ]),
                        Group::make([
                            ...array_map(static fn (Language $lang) => Input::make('attribute.translations_group.'.$lang->value.'.name')
                                ->required()
                                ->title(__(sprintf('Название [%s]', $lang->value))), Language::cases()),
                        ])
                    ]),
                ]),
                Layout::table('attribute_values', [
                    TD::make(__('Actions'))
                        ->align(TD::ALIGN_CENTER)
                        ->width('100px')
                        ->render(static fn (AttributeValue $model) => DropDown::make()
                            ->icon('bs.three-dots-vertical')
                            ->list([
                                ModalToggle::make(__('Edit'))
                                    ->name($editTitle)
                                    ->modalTitle(__('Edit'))
                                    ->modal('valueAttribute')
                                    ->icon($editIcon)
                                    ->method('saveValueAttribute', [
                                        'value' => $model->getKey()
                                    ]),

                                Button::make(__('Delete'))
                                    ->icon('bs.trash3')
                                    ->confirm(__('Вы уверены что хотите удалить?'))
                                    ->method('removeValueAttribute', [
                                        'value' => $model->getKey(),
                                    ])->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),
                            ])),
                    ...array_map(
                        static fn (Language $lang) => TD::make($lang->value.'.name', __($lang->name()))
                            ->render(static fn (AttributeValue $model) => $model
                                ->getTranslations()
                                ->keyBy('locale')
                                ->get($lang->value)
                                ->getAttribute('name')),
                        Language::cases()
                    ),
                ]),

            ])

        ];
    }

    public function save(Request $request, Attribute $attribute): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($attribute, $request, 'atm');

        $request->validate([
            'attribute.code' => 'required',
            'attribute.translations_group.*.name' => 'required',
        ]);

        $attributeValues = $request->collect('attribute')->except('translations_group')->toArray();
        $translations = $request->collect('attribute.translations_group')->toArray();

        if ($this->attributeService->saveWithTranslationGroup($attribute, $attributeValues, $translations) === null) {
            $this->toast->error(__('Ошибка сохранения!'));
            return null;
        }

        $this->toast->success('Успешное сохранение!');

        return $this->redirector->route('platform.systems.atm-office.attribute.edit', [
            'attribute' => $attribute->getKey()
        ]);
    }

    public function asyncGetValueAttribute(AttributeValue $value): array
    {
        $value->loadMissing('translations');
        $value->setAttribute('translations_group', $value->getTranslations()->keyBy('locale'));

        return [
            'value' => $value
        ];
    }

    public function saveValueAttribute(Request $request, AttributeValue $value)
    {
        $this->permissionService->saveContentPermissionCheck($value, $request, 'atm');

        $request->validate([
            'value.translations_group.*.name' => 'required',
            'value.options' => 'array',
        ]);

        $translations = $request->collect('value.translations_group')->toArray();
        $options = $request->collect('value.options')?->toArray() ?? [];
        $sort = $request->input('value.sort');

        if ($this->attributeValueService->saveWithTranslationGroup($value, [
            'attribute_id' => $this->attribute->getKey(),
            'options' => $options,
            'sort' => $sort,
        ], $translations) === null) {
            $this->toast->error(__('Ошибка сохранения!'));
            return null;
        }

        $this->toast->success('Успешное сохранение!');
    }

    public function removeValueAttribute(AttributeValue $value): void
    {
        if ($this->attributeValueService->deleteByModel($value)) {
            $this->toast->success('Запись удалена!');
            return;
        }

        $this->toast->error('Ошибка удаления!');
    }
}
