<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use RuntimeException;

final class ImgAdaptFromFrontendToComponentCommand extends Command
{
    /** @var string */
    protected $signature = 'img:adapt {--with-source}';

    /** @var string */
    protected $description = 'Change all img from native to blade component by regular expression. ';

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

            $newContent = $this->replaceImg($content);

            if ($this->options()['with-source'] === true) {
                $newContent = $this->replaceSrcset($newContent);
            }

            if (file_put_contents($file, $newContent) === false) {
                throw new RuntimeException("Не удалось записать измененный контент в файл: {$file}");
            }
        } catch (RuntimeException $e) {
            Log::channel('stderr')->info("Ошибка при обработке файла {$file}: ".$e->getMessage());
        }
    }

    protected function replaceImg(string $content): string
    {
        $pattern = '/<img[^A-Za-z\/>]*(?:(?:class\s*="([^"][-A-Za-z\d_ ]*?)")?|$^)[^A-Za-z\/>]*src="([^{"]+)"[^A-Za-z\/>]*(?:(?:alt\s*="([^"]*?)")?|$^)[^\/>]*?\/>/ims';

        return (string) preg_replace_callback($pattern, static function (array $match) {
            $class = mb_trim($match[1]);
            $imagePath = mb_trim($match[2]);
            $alt = isset($match[3]) ? mb_trim($match[3]) : '';

            if (empty($class)) {
                $result = "<x-image :image-path=\"asset('{$imagePath}')\"";
            } else {
                $result = "<x-image class=\"{$class}\" :image-path=\"asset('{$imagePath}')\"";
            }

            if (!empty($alt)) {
                $result = "{$result} alt=\"{$alt}\"";
            }

            $result .= '/>';

            return $result;
        }, $content);
    }

    protected function replaceSrcset(string $content): string
    {
        $pattern = '/<source\s+srcset="([^"{]+)"\s+media="([^"]+)"\s*\/>/ims';

        return (string) preg_replace_callback($pattern, static function (array $match) {
            $srcset = $match[1];
            $media = $match[2];
            return "<source srcset=\"{{ asset('{$srcset}') }}\" media=\"{$media}\"/>";
        }, $content);
    }
}
