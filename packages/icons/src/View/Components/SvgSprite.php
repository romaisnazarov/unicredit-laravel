<?php

declare(strict_types=1);

namespace Tech\Icons\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;
use Cat4year\SvgReuser\SvgException;
use Cat4year\SvgReuser\SvgStorage;

final class SvgSprite extends Component
{
    public function __construct(public bool $onlyUsed = false)
    {
    }

    public function render(): View|null
    {
        $skipSvg = request()->query('skip_svg') === 'true';
        if (!$skipSvg) {
            /** @var SvgStorage $svgStorage */
            $svgStorage = app('svgStorage');

            try {
                $svg = $svgStorage->getSprite($this->onlyUsed, config('svg-reuser.default_class_svg_sprite'));
            } catch (SvgException $e) {
                Log::warning($e->getMessage());
            }
        }

        return isset($svg) ? view('svg-reuser::components.svg-sprite', ['svg' => $svg]) : null;
    }
}
