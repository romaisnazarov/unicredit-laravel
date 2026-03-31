<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Tech\MainKernel\Services\Clone\ModelCloner;
use Str;
use Throwable;

#[AsCommand(name: 'model:copy', description: 'Copy Model')]
class CopyModelCommand extends Command
{
    protected $signature = 'model:copy
                    {--class= : The model class to use}
                    {--id= : The model ID to use}';

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $class = $this->option('class');
        $id = $this->option('id');
        $model = app($class)->findOrFail($id);
        $cloneId = Str::uuid()->toString();
        $routeName = sprintf('%s|%s', $cloneId, $model->getAttribute('route_name'));
        $cloneModel = new ModelCloner()->deepClone($model, [
            'id' => $cloneId,
            'route_name' => $routeName,
        ]);
        dd($model, $cloneModel, $cloneId);
    }
}
