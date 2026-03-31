<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Migrator\Services\BaseMigration;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Models\Coins\CoinTranslation;

class CoinMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'title', 'content', 'coin_id', 'locale'
    ];
    public function __construct()
    {
        $foreignKey = 'coin_id';
        parent::__construct(app(Coin::class), app(CoinTranslation::class), $foreignKey);
    }

    public static function slug(): string
    {
        return 'coin';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(fn (CoinTranslation $translation) => $translation->only($this->fieldsTranslation));
    }
}
