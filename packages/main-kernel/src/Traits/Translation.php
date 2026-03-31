<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * @template TTranslationModel
 *
 * @property-read string $translationForeignKey
 */
trait Translation
{
    /**
     * @return HasOne<TTranslationModel, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne($this->getTranslationClassName(), $this->translationForeignKey ?? null)
            ->where('locale', app()->getLocale());
    }

    /**
     * @return HasMany<TTranslationModel, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany($this->getTranslationClassName(), $this->translationForeignKey ?? null)
            ->groupBy('id', 'locale');
    }

    /**
     * @return HasOne<TTranslationModel, $this>
     */
    public function translation_or_default(): HasOne
    {
        return $this->hasOne($this->getTranslationClassName(), $this->translationForeignKey ?? null)
            ->selectRaw('*, CASE WHEN locale = \''.app()->getLocale().'\' THEN 1 when locale = \''.config('app.default_locale').'\' then 2 else 3 end s ')
            ->orderBy('s');
    }


    /**
     * @return HasOne<TTranslationModel, $this>
     */
    public function tod(): HasOne
    {
        return $this->translation_or_default();
    }

    /**
     * @return class-string<TTranslationModel>
     */
    public function getTranslationClassName(): string
    {
        $className = sprintf('%sTranslation', __CLASS__);

        if (!class_exists($className)) {
            throw new RuntimeException('Translation class "'.$className.'" not found');
        }

        /** @var class-string<TTranslationModel> $className */
        return $className;
    }

    public function getTranslations(): Collection
    {
        return $this->getAttribute('translations');
    }
    public function localeField(): string
    {
        return 'locale';
    }
}
