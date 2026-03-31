<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use LdapRecord\Models\Model;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Migrator\Services\ImageHelper;
use Tech\Various\Content\Enums\AttachmentType;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Banners\BannerTranslation;

final class BannersMigration extends AbstractMigrate
{
    public function __construct(
        protected Banner $banner,
        protected BannerTranslation $bannerTranslation
    ) {
    }

    public function version(): string
    {
        return '0.0.2';
    }

    public static function slug(): string
    {
        return 'banners';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->banner::query()
            ->select([
                'id',
                'active',
                'sort',
                'setting_icon_id'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->bannerTranslation->query()
            ->with(['attachments'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('banner_id', $params['params']))
            ->get();

        $attachments = $translations->map(static fn (BannerTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
            sprintf(
                '%s%s.%s',
                $attachment->getAttribute('path'),
                $attachment->getAttribute('name'),
                $attachment->getAttribute('extension')
            ),
            implode('|', [
                'translation',
                $translation->getAttribute('locale'),
                $translation->getAttribute('banner_id')
            ]),
            $attachment->getAttribute('original_name'),
            $attachment->getAttribute('group')
        )));

        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        $translations = $translations
            ->select([
                'title',
                'description',
                'footnote_description',
                'button_caption',
                'button_link',
                'tab_title',
                'bullets',
                'setting_icon_id',
                'banner_id',
                'locale',
                'description_position_top',
                'button_target_blank',
                'admin_title',
                'data'
            ])
            ->map(static function (array $bannerTranslation) {
                if (isset($bannerTranslation['bullets']) && $bannerTranslation['bullets'] instanceof Collection) {
                    $bannerTranslation['bullets'] = $bannerTranslation['bullets']->toArray();
                }

                return $bannerTranslation;
            })
            ->toArray();

        return [
            'items' => $items->toArray(),
            'translations' => $translations,
        ];
    }

    public function up(?array $data = null): bool
    {
        return match ($data['version'] ?? null) {
            '0.0.2' => $this->up_v_0_0_2($data),
            default => $this->up_v_0_0_1($data),
        };
    }

    public function down(?array $data = null): bool
    {
        return true;
    }



    public function up_v_0_0_2(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        //тут мы получили все файлы с готовыми id для sync
        $attachments = $this->saveAttachments($data['attachments'] ?? []);

        //сделали мапу чтобы удобно было вытащить id файлов
        $attachmentsMap = collect($attachments)->groupBy('key')->map->pluck('id');

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->banner->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('banner_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('banner_id', $itemsIdDb);

        $itemsCreateArray = $itemsCreate->toArray();
        foreach ($itemsCreateArray as $item) {
            $this->banner::create($item);
        }

        foreach ($itemsUpdate->toArray() as $item) {
            $this->banner::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->bannerTranslation::create($item);
            //готовим ключ, по которому мы найдем ве id файлов
            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('banner_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->bannerTranslation::query()
                ->where('locale', $item['locale'])
                ->where('banner_id', $item['banner_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('banner_id')
            ]);

            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        return true;
    }

    protected function syncAttachments(\Illuminate\Database\Eloquent\Model $model, string $key, Collection $attachmentsMap): void
    {
        if ($attachmentsMap->has($key)) {
            $model->attachments()->sync($attachmentsMap->get($key));
        }
    }

    public function up_v_0_0_1(?array $data = null): bool
    {
        $items = collect($data['items']);
        $languages = collect($data['languages']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->banner->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();
        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsCreateLanguages = $languages->whereNotIn('banner_id', $itemsIdDb);
        if ($itemsCreate instanceof Model) {
            $itemsCreate = collect($itemsCreate);
        }

        if ($itemsCreateLanguages instanceof Model) {
            $itemsCreateLanguages = collect($itemsCreateLanguages);
        }

        $itemModel = $this->banner;

        $itemsCreate->each(static function (array $item) use ($itemModel): void {
            $model = new $itemModel();
            $model = $model->mergeFillable(['id', 'page_section_builder_id']);
            $model->fill($item)->save();
        });

        //todo: fake data
        $attachments[] = ImageHelper::generateAndLoadAttachmentIfNotExist(
            3840,
            1200,
            ImageHelper::makeGroupByBreakpoints(AttachmentType::BANNER, BreakpointEnum::XXL)
        );
        $attachments[] = ImageHelper::generateAndLoadAttachmentIfNotExist(
            2880,
            1200,
            ImageHelper::makeGroupByBreakpoints(AttachmentType::BANNER, BreakpointEnum::LG)
        );
        $attachments[] = ImageHelper::generateAndLoadAttachmentIfNotExist(
            750,
            960,
            ImageHelper::makeGroupByBreakpoints(AttachmentType::BANNER, BreakpointEnum::XS)
        );
        $itemsCreateLanguages->each(function (array $item) use ($attachments): void {
            if (!empty($item['qr_title'])) {
                $attachmentsWithQr = array_merge($attachments, [$this->createQr()]);
            }

            $bannerTranslation = $this->bannerTranslation::create($item);

            $bannerTranslation->attachments()->sync($attachmentsWithQr ?? $attachments);
        });

        return true;
    }

    private function createQr(): int
    {
        return ImageHelper::generateAndLoadAttachmentIfNotExist(
            80,
            80,
            'banner_qr',
            bgColor: '#fff',
            textColor: '#262626',
        );
    }
}
