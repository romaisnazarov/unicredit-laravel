<?php

declare(strict_types=1);

namespace Tech\MainKernel\Views;

use Illuminate\Support\Facades\File;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Throwable;

final class Changelog extends Component
{
    public function render(): View
    {
        $changelog = $this->getParsedChangelog();

        return view('main-kernel::platform.changelog', compact('changelog'));
    }

    private function getParsedChangelog(): string
    {
        $path = base_path('CHANGELOG.md');

        if (!File::exists($path)) {
            return '<p>Файл CHANGELOG.md не найден</p>';
        }

        try {
            $changelogMdContent = File::get($path);
        } catch (Throwable) {
            return '<p>Ошибка чтения файла CHANGELOG.md</p>';
        }

        return Str::markdown($changelogMdContent);
    }
}
