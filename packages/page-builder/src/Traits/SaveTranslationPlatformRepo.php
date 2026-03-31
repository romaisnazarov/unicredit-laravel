<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Page\Builder\Model\Contracts\HasTranslation;
use Tech\Page\Builder\Model\Contracts\ModelTranslation;

trait SaveTranslationPlatformRepo
{
    public function saveFromPlatform(HasTranslation&Model $model, array $data): bool
    {
        return $model->fill($data)->save();
    }

    /**
     * @var array<string, array> $translations
     */
    public function saveTranslations(HasTranslation&Model $model, array $translations): void
    {
        $model->loadMissing('translations');
        /** @var Collection<string, ModelTranslation> $collectTranslations */
        $collectTranslations = $model->getTranslations()->keyBy($model->localeField());

        foreach ($translations as $lang => $translation) {
            if ($collectTranslations->has($lang)) {
                /** @var ModelTranslation $modelTranslation */
                $modelTranslation = $collectTranslations->get($lang);
                $modelTranslation->update($translation);
                continue;
            }

            $model->translations()->create([
                $model->localeField() => $lang,
                ...$translation
            ]);
        }
    }
}
