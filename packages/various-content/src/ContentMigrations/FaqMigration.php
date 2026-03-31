<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Migrator\Services\BaseMigration;
use Tech\Various\Content\Models\Faq\Faq;
use Tech\Various\Content\Models\Faq\FaqTranslation;

class FaqMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'title', 'content', 'faq_id', 'locale'
    ];
    public function __construct()
    {
        $foreignKey = 'faq_id';
        parent::__construct(app(Faq::class), app(FaqTranslation::class), $foreignKey);
    }

    public static function slug(): string
    {
        return 'faq';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(fn (FaqTranslation $translation) => $translation->only($this->fieldsTranslation));
    }
}
