<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use InvalidArgumentException;
use File;

final class CreatorMigration
{
    private Filesystem $files;

    private string $customStubPath;

    public function __construct(Filesystem $files, $customStubPath)
    {
        $this->files = $files;
        $this->customStubPath = $customStubPath;
    }

    public function create(string $name, string $slug, string $path, ?array $params, ?string $prefix = '', ?array $deleteIds = []): string
    {
        $name = $prefix.implode('_', [$name, $slug]);

        $className = app(RegisterMigration::class)->getBySlug($slug);

        $class = app($className);
        $migrationData = [
            'version' => $class->version(),
            ...$class->createData($params ?? []),
        ];

        $this->ensureMigrationDoesntAlreadyExist($name, $path);

        $stub = $this->getStub();

        $migrationPath = $this->getPath($name, $path);

        $this->files->ensureDirectoryExists(dirname($migrationPath));

        $this->copyFilesAndTransformMigrationData($migrationData, $class, $name, $path);

        $this->files->put(
            $migrationPath,
            $this->populateStub($stub, $className, $migrationData, $deleteIds)
        );

        Artisan::call('migrator:pint', ['--file' => $migrationPath]);

        return $migrationPath;
    }

    private function copyFilesAndTransformMigrationData(array &$migrationData, AbstractMigrate $class, string $name, string $path): void
    {
        /**
         * @var Attachment $attachment
         * */
        $copyPath = $this->getTmpPathAttachment($name, $path);

        foreach ($class->getAttachments() as $attachment) {
            $storagePathFile = storage_path('app/public/'.$attachment->getFilePath());
            $tmpPathFile = sprintf('%s/%s', $copyPath, $attachment->getFilePath());

            $explodeFilePath = explode('/', $tmpPathFile);
            array_pop($explodeFilePath);

            File::ensureDirectoryExists(implode('/', $explodeFilePath), 0755);

            if (!File::exists($tmpPathFile)) {
                File::copy($storagePathFile, $tmpPathFile);
            }

            $migrationData['attachments'][] = [
                'path' => $attachment->getFilePath(),
                'key' => $attachment->getKey(),
                'original_name' => $attachment->getFileName(),
                'group' => $attachment->getGroup(),
            ];
        }
    }

    private function populateStub($stub, $class, array $migrationData, array $deleteIds = []): string
    {
        $deleteStatement = '';
        if (!empty($this->removeIntIds($deleteIds))) {
            $migrationModelMap = array_flip(config('content-migrations.models', []));
            $deleteStatement = isset($migrationModelMap[$class])
                ? $migrationModelMap[$class]."::whereIn('id', ['".implode("','", $deleteIds)."'])->delete();"
                : '';
        }

        return str_replace(
            ['{{class}}', '{{migration_data}}', '{{delete_statement}}'],
            [$class,  $this->varExportPretty($migrationData, true), $deleteStatement],
            $stub
        );
    }

    private function varExportPretty(array $expression, bool $return = false): ?string
    {
        $export = var_export($expression, true);
        $export = preg_replace("/^( *)(.*)/m", '$1$1$2', $export);
        $array = preg_split("/\r\n|\n|\r/", $export);
        $array = preg_replace(["/\s*array\s\($/", "/\)(,)?$/", "/\s=>\s$/"], [null, ']$1', ' => ['], $array);
        $export = implode(PHP_EOL, array_filter(["["] + $array));
        if ($return) {
            return $export;
        }

        echo $export;

        return null;
    }

    private function getStub(): string
    {
        $stub = $this->files->exists($customPath = $this->customStubPath.'/migration.create.stub')
            ? $customPath
            : $this->stubPath().'/migration.create.stub';

        return $this->files->get($stub);
    }

    private function ensureMigrationDoesntAlreadyExist($name, $migrationPath = null): void
    {
        if (! empty($migrationPath)) {
            $migrationFiles = $this->files->glob($migrationPath.'/*.php');

            foreach ($migrationFiles as $migrationFile) {
                $this->files->requireOnce($migrationFile);
            }
        }

        if (class_exists($className = $this->getClassName($name))) {
            throw new InvalidArgumentException("A {$className} class already exists.");
        }
    }
    private function getPath($name, $path): string
    {
        return $path.'/'.$this->getDatePrefix().'_'.$name.'.php';
    }

    private function getTmpPathAttachment($name, $path): string
    {
        return $path.'/attachments/'.$this->getDatePrefix().'_'.$name;
    }

    private function getClassName($name): string
    {
        return Str::studly($name);
    }

    private function getDatePrefix(): string
    {
        return date('Y_m_d_His');
    }

    public function stubPath(): string
    {
        return __DIR__.'/stubs';
    }

    private function removeIntIds(array $ids): array
    {
        return array_filter($ids, static fn ($value) => ! (filter_var($value, FILTER_VALIDATE_INT) !== false));
    }
}
