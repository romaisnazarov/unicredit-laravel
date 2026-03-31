<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Documents;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Orchid\Attachment\File;
use Orchid\Attachment\Models\Attachment;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\Documents\DocumentTranslation;
use Tech\Various\Content\Platform\Filters\DocumentFilter;
use Throwable;

final class DocumentRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'document';

    public function __construct(
        private readonly Document $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->get();
    }

    public function getAllWithAttachments(): Collection
    {
        return $this->model::query()
            ->with(['tod.attachments'])
            ->get();
    }

    public function getById(string $id)
    {
        return $this->model::query()
            ->with([
                'tod' => static fn ($query) => $query->with(['attachments'])
            ])
            ->select(['id'])
            ->where('id', $id)
            ->where('active', true)
            ->first();
    }

    public function getByTitle(string $title)
    {
        return $this->model::query()
            ->with([
                'tod' => static fn ($query) => $query->with(['attachments'])
            ])
            ->whereHas('tod', static function ($query) use ($title): void {
                $query->where('title', $title);
            })
            ->where('active', true)
            ->first();
    }

    public function getByIds(array $id): Collection
    {
        return $this->model::query()->with([
            'tod' => static fn ($query) => $query->with(['attachments'])
        ])
            ->select([
                'id'
            ])
            ->whereIn('id', $id)
            ->where('active', true)
            ->get();
    }

    public function findForPlatformEdit(string|Document $item): ?Document
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        return $item->load([
            'translation' => static fn (HasOne|Relation $query) => $query->with('attachments')
        ]);
    }

    /**
     * @return LengthAwarePaginator<Document>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([DocumentFilter::class])
            ->with(['translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Document $model, array $data, array $translations = null, array $publishSchedule): Document
    {
        return DB::transaction(static function () use ($model, $data, $translations, $publishSchedule) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, DocumentTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                if (!isset($translation['attachments'])) {
                    continue;
                }
                $attachments = $translation['attachments'];
                unset($translation['attachments']);
                if ($collectTranslations->has($lang)) {
                    /** @var DocumentTranslation $translationModel */
                    $translationModel = $collectTranslations->get($lang);
                    $translationModel->update($translation);
                } else {
                    $translationModel = $model->translations()->create([
                        'locale' => $lang,
                        ...$translation
                    ]);
                }

                $translationModel->attachments()->sync($attachments);
            }

            if (!empty($publishSchedule)) {
                if ($model->publishSchedule) {
                    $model->publishSchedule->update($publishSchedule);
                } else {
                    $model->publishSchedule()->create($publishSchedule);
                }
            }
            return $model;
        }, 2);
    }

    public function delete(string|Document $item): mixed
    {
        if ($item instanceof Document) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'active'])
            ->with([
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'document_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function createDocumentWithTitle(string|int $title, ?string $adminTitle = null, ?array $documentData = [], ?string $locale = null): Document
    {
        $document = $this->model::query()->create($documentData);
        $document->tod()->create($translationData ?? [
            'title' => $title,
            'admin_title' => $adminTitle,
            'locale' => $locale ?? config('app.locale'),
        ]);

        return $document;
    }

    public function getAttachments(Document $document): ?Collection
    {
        return $document->loadMissing('tod.attachments')->tod?->attachments;
    }

    public function updateDocumentAttachments(Document $document, string $filePath, string $fileName): void
    {
        $document->loadMissing(['tod.attachments']);
        /** @var Attachment $currentAttachment */
        $currentAttachment = $document->tod?->attachments->first();

        if ($currentAttachment) {
            $currentAttachment->delete();
        }

        $uploadedFile = new UploadedFile(
            $filePath,
            $fileName,
            mime_content_type($filePath),
            null,
            true
        );

        $attachment = new File($uploadedFile, group: 'document')->load();

        if ($document->tod) {
            $document->tod->attachments()->create($attachment->toArray());
        }
    }
}
