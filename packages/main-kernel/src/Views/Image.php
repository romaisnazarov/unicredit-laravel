<?php

declare(strict_types=1);

namespace Tech\MainKernel\Views;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Orchid\Attachment\Models\Attachment;

final class Image extends Component
{
    public function __construct(
        public ?string $class = '',
        public ?string $imagePath = '',
        public ?string $alt = '',
        public ?Attachment $image = null,
    ) {
    }

    public function render(): View
    {
        return view('main-kernel::image.base');
    }

    public function shouldRender(): bool
    {
        return $this->image?->id !== null || ! empty($this->imagePath);
    }
}
