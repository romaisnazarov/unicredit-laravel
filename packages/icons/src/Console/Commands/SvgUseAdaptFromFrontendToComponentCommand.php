<?php

declare(strict_types=1);

namespace Tech\Icons\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use RuntimeException;

final class SvgUseAdaptFromFrontendToComponentCommand extends Command
{
    /** @var string */
    protected $signature = 'icons:use-adapt';

    /** @var string */
    protected $description = 'Change all svg use tags from native to blade component by regular expression';

    public function handle(): void
    {
        $directoriesForChange = [
            base_path('packages'),
        ];

        $files = $this->findFilesByDirectory($directoriesForChange);

        $this->handleFiles($files);
    }

    /**
     * @param non-empty-array<string> $directories
     * @return array<string>
     */
    protected function findFilesByDirectory(array $directories): array
    {
        $files = [];

        foreach ($directories as $directory) {
            if (!is_dir($directory)) {
                continue;
            }

            $files = [...$files, ...$this->rglob(mb_rtrim($directory, '/').'/**.blade.php')];
        }

        return array_unique($files);
    }

    /**
     * @return list<string>
     */
    private function rglob(string $pattern, int $flags = 0): array
    {
        $files = glob($pattern, $flags) ?: [];
        foreach (glob(dirname($pattern).'/*', GLOB_ONLYDIR | GLOB_NOSORT) ?: [] as $dir) {
            $files = array_merge([], ...[$files, $this->rglob($dir."/".basename($pattern), $flags)]);
        }

        return $files;
    }

    /**
     * @param array<string> $files
     */
    private function handleFiles(array $files): void
    {
        foreach ($files as $file) {
            $this->handleFile($file);
        }
    }

    private function handleFile(string $file): void
    {
        try {
            $content = file_get_contents($file);

            if ($content === false) {
                throw new RuntimeException("Не удалось прочитать файл: {$file}");
            }

            $newContent = $this->replaceSvgUse($content);

            if (file_put_contents($file, $newContent) === false) {
                throw new RuntimeException("Не удалось записать измененный контент в файл: {$file}");
            }
        } catch (RuntimeException $e) {
            Log::channel('stderr')->info("Ошибка при обработке файла {$file}: ".$e->getMessage());
        }
    }

    protected function replaceSvgUse(string $content): string
    {
        $pattern = '/<svg\s*(?:class\s*="([^"][-A-Za-z\d_ ]*?)"|[^\>]*?)[^\>]*?>\s*<use\s+href="#([^"]+)".*?\/>\s*<\/svg>/ims';

        return (string) preg_replace_callback($pattern, static function (array $match) {
            $class = mb_trim($match[1]);
            $slug = mb_trim($match[2]);
            if (empty($class)) {
                return "<x-svg-use slug=\"{$slug}\"/>";
            }

            return "<x-svg-use class=\"{$class}\" slug=\"{$slug}\"/>";
        }, $content);
    }
}
