<?php

declare(strict_types=1);

namespace Tech\MainKernel\Views;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Contracts\BreakpointStrategy;

/**
 * @phpstan-type AttachmentsWithBreakpoints Collection<string, Attachment>
 */
final class Picture extends Component
{
    /**
     * @param AttachmentsWithBreakpoints $attachments
     */
    public function __construct(
        public ?string $class,
        public ?string $imageClass,
        public Collection $attachments,
        private readonly BreakpointStrategy $strategy
    ) {
    }

    public function render(): View
    {
        $this->sortAttachments();
        $imageKey = $this->attachments->get($this->strategy->defaultBreakpoint())
            ? $this->strategy->defaultBreakpoint()
            : $this->attachments->keys()->last();
        $imageAttachment = $this->attachments->get($imageKey);
        $sources = $this->attachments->forget($imageKey);

        return view('main-kernel::picture.base', [
            'image' => $imageAttachment,
            'sources' => $sources,
            'isMobileFirst' => $this->strategy->isMobileFirst()
        ]);
    }

    public function shouldRender(): bool
    {
        return $this->attachments->isNotEmpty();
    }

    private function sortAttachments(): void
    {
        /** @var array<string> $order */
        $order = $this->strategy->breakpointsOrder();
        $currentKeys = $this->attachments->keys()->all();
        $filteredOrder = array_values(array_intersect($order, $currentKeys));
        if ($currentKeys === $filteredOrder) {
            return;
        }

        $orderMap = array_flip($order);
        $this->attachments = $this->attachments
            ->only($order)
            ->filter()
            ->sortBy(static fn ($value, $key) => $orderMap[$key]);
    }
}
