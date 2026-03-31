<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;

/**
 * @phpstan-type SeedDataWithTranslation array{
 *     items: list<array{id: string, ...}>,
 *     translations: list<array{locale: value-of<Language>, ...}>
 *     }
 */
final class InitPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = require database_path().'/seeders/data.php';
        app(SiteSectionTypeRepository::class)->insertWithLang($data['site_types']);
        app(PageBuilderRepository::class)->insertWithLang($data['pages']);
        app(PageSectionBuilderRepository::class)->insertWithLang($data['sections']);
    }
}
