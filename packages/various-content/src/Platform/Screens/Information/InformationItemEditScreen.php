<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Information;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Services\FileService;
use Tech\Various\Content\Enums\InformationItemType;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Repositories\Information\InformationItemBannerRepository;
use Tech\Various\Content\Repositories\Information\InformationItemDocumentRepository;
use Tech\Various\Content\Repositories\Information\InformationItemInformationRepository;
use Tech\Various\Content\Repositories\Information\InformationItemProgramRepository;
use Tech\Various\Content\Repositories\Information\InformationItemRepository;
use Tech\Various\Content\Repositories\Information\InformationItemUniversalCardCategoryRepository;
use Tech\Various\Content\Services\Information\Types\AbstractType;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;

class InformationItemEditScreen extends Screen
{
    public ?InformationItem $item = null;
    public ?AbstractType $type = null;

    public function __construct(
        private InformationItemRepository                               $repository,
        private readonly InformationItemDocumentRepository              $informationItemDocumentRepository,
        private readonly InformationItemBannerRepository                $informationItemBannerRepository,
        private readonly InformationItemProgramRepository               $informationItemProgramRepository,
        private readonly InformationItemUniversalCardCategoryRepository $informationItemUniversalCardCategoryRepository,
        private readonly InformationItemInformationRepository           $informationItemInformationRepository,
        private readonly BlockMapperRegistry                            $blockMapperRegistry,
        private readonly FileService                                    $fileService,
        private readonly ModelSaver                                     $modelSaver,
    ) {
    }

    public function query(InformationItem $informationItem): iterable
    {
        $informationItem->load([
            'translations' => static fn ($query) => $query->with(['attachments']),
        ]);

        $informationItem->setAttribute('translations_group', $informationItem->translations->keyBy('locale'));
        $type = app(InformationItemType::tryFrom($informationItem->type)?->typeClass());

        $type->setItem($informationItem);

        return [
            'item' => $informationItem,
            'type' => $type,
        ];
    }


    public function name(): ?string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->icon('bs.check-circle')
                ->method('save')
                ->canSee($this->item?->exists),

            Button::make(__('Сохранить и вернуться'))
                ->type(Color::WARNING)
                ->icon('bs.return')
                ->method('saveAndReturn')
                ->canSee($this->item?->exists),
            Link::make('Вернуться')->route('platform.systems.information.edit', [
                'information' => $this->item?->information_id,
            ])
                ->canSee($this->item?->exists)
        ];
    }

    public function layout(): iterable
    {
        //todo: need refactor
        $templatesMap = [
            'step'              => 'InformationItemStepTemplate',
            'document'          => 'InformationItemDocumentTemplate',
            'information'       => 'InformationItemTemplate',
            'text_list'         => 'InformationItemTextListTemplate',
            'two_picture_cards' => 'InformationItemTwoPictureCardsTemplate',
            'universal_card'    => 'UniversalCardTemplate',
        ];

        $hasTemplate = isset($templatesMap[$this->item->type]);
        $enum = $hasTemplate
            ? $templatesMap[$this->item->type]
            : 'InformationTemplate';

        $templateNamespace = $this->item->type === 'universal_card'
            ? 'Tech\\Various\\Content\\Enums\\Universal\\'
            : 'Tech\\Various\\Content\\Enums\\Information\\';

        return array_filter([
            Layout::rows([
                Switcher::make('item.active')
                    ->title('Активность')
                    ->sendTrueOrFalse(),
                Select::make('item.template')
                    ->title('Шаблон вывода')
                    ->fromEnum($templateNamespace.$enum, 'name')
                    ->canSee($hasTemplate),
            ]),
            $this->type->getPlatformLayout()
        ]);
    }

    public function save(Request $request, InformationItem $informationItem): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translation', 'translations_group'])->toArray();

        if ($request->has('item.translations_group')) {
            $translationsMapData = $this->prepareTranslationContent(
                $request->collect('item.translations_group')
            )->toArray();
        } else {
            $localeKey = $request->input('item.translation.locale') ?? app()->getLocale();
            $translationsMapData[$localeKey] = $request->collect('item.translation')->toArray();
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $informationItem->getKey(),
                $request->user()->id
            ),
            function () use ($informationItem, $itemData, $translationsMapData, $request) {
                $this->repository->saveFromPlatform($informationItem, $itemData, $translationsMapData);
                switch ($informationItem->type) {
                    case "information":
                        $this->saveTemplates($request, $this->informationItemInformationRepository);
                        break;
                    case "program":
                        $this->saveTemplates($request, $this->informationItemProgramRepository);
                        break;
                    case "banner":
                        $this->saveTemplates($request, $this->informationItemBannerRepository);
                        $informationItem->banners()->sync($request->get('banner'));
                        break;
                    case "benefit":
                        $informationItem->benefits()->sync($request->get('benefit'));
                        break;
                    case "universal_card":
                        $this->saveUniversalCardCategory($request);
                        break;
                    case "editor":
                        $this->saveEditor($request, $informationItem);
                        break;
                }

                if ($informationItem->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.information.item.edit', [
                        'informationItem' => $informationItem->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function saveAndReturn(Request $request, InformationItem $informationItem): ?RedirectResponse
    {
        $res = $this->save($request, $informationItem);
        return $res ?? redirect()->route('platform.systems.information.edit', [
            'information' => $informationItem->getAttribute('information_id'),
        ]);
    }

    public function saveDocuments(Request $request): void
    {
        $informationItemDocuments = [];
        foreach ($request->get('documents') as $k => $documentId) {
            $informationItemDocuments[$documentId] = [
                'sort' => $k
            ];
        }

        $this->item->documents()->syncWithoutDetaching($informationItemDocuments);

        Toast::info('Документы добавлены!');
    }

    public function saveTemplates(Request $request, $repository): void
    {
        $all = $request->all();

        foreach ($all as $key => $value) {
            if (str_starts_with($key, 'templates|')) {
                $id = explode('|', $key)[1];
                $template = $value;

                $repository
                    ->model
                    ->where('id', $id)
                    ->update(compact('template'));
            }
        }
    }

    public function savePrograms(Request $request): void
    {
        $informationItemPrograms = [];
        if (empty($request->get('programs'))) {
            Toast::error('Не указаны программы для добавления');

            return;
        }
        foreach ($request->get('programs') as $k => $programId) {
            $informationItemPrograms[$programId] = [
                'sort' => $k
            ];
        }

        $this->item->programs()->syncWithoutDetaching($informationItemPrograms);

        Toast::info('Программы добавлены!');
    }

    public function saveInformations(Request $request): void
    {
        $informationItemInformation = [];
        foreach ($request->get('information') as $k => $informationId) {
            $informationItemInformation[$informationId] = [
                'sort' => $k
            ];
        }

        $this->item->informations()->syncWithoutDetaching($informationItemInformation);

        Toast::info('Блок добавлен!');
    }

    public function saveUniversalCardCategory(Request $request): void
    {
        if (empty($request->get('category'))) {
            Toast::error('Не указана категория карточек');

            return;
        }

        $this->item->universalCardCategory()->sync($request->get('category'));

        Toast::info('Категория добавлена!');
    }

    /**
     * @throws Throwable
     */
    public function saveCashback(Request $request, InformationItem $informationItem): void
    {
        $data = $request->collect('item');
        $dataForSave = $this->modelSaver->prepareData($data, ['partners']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($informationItem, $dataForSave, $syncClosure);

        Toast::info('Данные успешно сохранены');
    }

    public function saveEditor(Request $request, InformationItem $informationItem): void
    {
        $editorContent = json_decode(
            $request->collect('item.translation.data')->get('content', '{}'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        if (empty($editorContent)) {
            $this->saveEditorItemData($request, $informationItem, $editorContent, []);
        }

        $blocks = &$editorContent['blocks'];

        $files = $this->blockMapperRegistry->extractIds($blocks);

        if (!empty($files)) {
            $this->blockMapperRegistry->replaceIdsWithHashes($blocks, $this->fileService->getFilesHashMapById($files));
        }

        $this->saveEditorItemData($request, $informationItem, $editorContent, $files);

        Toast::info('Данные успешно сохранены');
    }

    public function deleteInformationItemUniversalCardCategory($informationItemUniversalCardCategory): void
    {
        $this->informationItemUniversalCardCategoryRepository->delete($informationItemUniversalCardCategory); //todo
        Toast::info('Категория удалена!');
    }

    public function deleteInformationItemBanner(string $informationItemBanner): void
    {
        $this->informationItemBannerRepository->delete($informationItemBanner);
        Toast::info('Баннер удален!');
    }

    public function deleteInformationItemInformation(string $informationItemInformation): void
    {
        $this->informationItemInformationRepository->delete($informationItemInformation);
        Toast::info('Баннер удален!');
    }

    public function deleteInformationItemProgram(string $informationItemProgram): void
    {
        $this->informationItemProgramRepository->delete($informationItemProgram); //todo
        Toast::info('Программа удалена!');
    }

    public function deleteInformationItemDocument(string $informationItemDocument): void
    {
        $this->informationItemDocumentRepository->delete($informationItemDocument);
        Toast::info('Документ удален!');
    }

    private function prepareTranslationContent(Collection $translationGroups): Collection
    {
        return $translationGroups->map(function ($data) {
            $editorContent = json_decode(
                data_get($data, 'content') ?? '{}',
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!empty($editorContent)) {
                $blocks = &$editorContent['blocks'];
                $files = $this->blockMapperRegistry->extractIds($blocks);

                if (!empty($files)) {
                    $data['attachments'] = $files;
                    $this->blockMapperRegistry->replaceIdsWithHashes(
                        $blocks,
                        $this->fileService->getFilesHashMapById($files)
                    );
                }
                $data['content'] = $editorContent;
            }

            return $data;
        });
    }

    private function saveEditorItemData(Request $request, InformationItem $item, array $editorContent, array $files): bool
    {
        $modelSaver = app(ModelSaver::class);
        $data = $request->collect('item');
        $dataForSave = $modelSaver->prepareData($data);
        $dataForSave['translation']['sync']['attachments'] = $files;
        $dataForSave['translation']['fill']['data']['content'] = json_encode($editorContent, JSON_THROW_ON_ERROR);
        $syncClosure = $modelSaver->makeSyncClosure();
        $modelSaver->saveFromPlatform($item, $dataForSave, $syncClosure);

        return true;
    }
}
