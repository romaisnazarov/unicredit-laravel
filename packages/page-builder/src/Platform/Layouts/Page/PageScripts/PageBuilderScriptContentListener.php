<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Layouts\Page\PageScripts;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;

class PageBuilderScriptContentListener extends Listener
{
    private bool $linkSee;

    public function __construct(bool $linkSee = true)
    {
        $this->linkSee = $linkSee;
    }

    protected $targets = [
        'script.is_src',
    ];

    protected function layouts(): iterable
    {
        return [
            Layout::block([
                Layout::rows([
                    Switcher::make('script.is_src')
                        ->sendTrueOrFalse()
                        ->value(true)
                        ->title(__('Ссылка/Код'))
                        ->help("Привыборе 'Код' не забудьте вставить необходимые теги, например &lt;script&gt;")
                ]),

                Layout::rows([
                    TextArea::make('script.content')
                        ->max(255)
                        ->rows($this->linkSee ? 1 : 10)
                        ->title($this->linkSee ? __('Ссылка') : __('Код')),
                ])
            ]),
        ];
    }

    public function handle(Repository $repository, Request $request): Repository
    {
        info($request->input('script.is_src'));
        $this->linkSee = (bool)$request->input('script.is_src');
        return $repository->set('script.is_src', $request->input('script.is_src'));
    }
}
