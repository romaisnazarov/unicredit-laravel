<?php

declare(strict_types=1);

namespace Tech\Various\Content\Presenters;

use Tech\MainKernel\Presenters\BasePresenter;

class DocumentPresenter extends BasePresenter
{
    public function label(): string
    {
        return "Документы";
    }

    public function title(): string
    {
        return $this->getTitle();
    }

    public function subTitle(): string
    {
        $this->ensureLoaded('tod.attachments');
        $attachment = $this->entity->tod?->attachments?->first();

        return $attachment
            ? "Документ: {$attachment->original_name}"
            : 'Документ';
    }

    public function url(): string
    {
        return route('platform.systems.document.edit', [
            'document' => $this->entity->id,
        ]);
    }

    protected function getTitle(): string
    {
        $this->ensureLoaded('tod.attachments');

        return $this->entity->tod?->title
            ?? $this->entity->tod?->attachments?->first()?->original_name
            ?? '';
    }
}
