<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Views\Components;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Tech\Auth\Platform\Http\Context\PublicAuthContext;

class EditableSection extends Component
{
    public function __construct(
        protected Request $request,
        protected ?Collection $buttons = null,
        protected ?string $sectionId = null
    ) {
    }

    public function shouldBeRender(): bool
    {
        /**
         * @var PublicAuthContext $publicAuthContext
         * */
        return $this->buttons !== null && $this->request::getContext()->getPublicAuthContext()->isLoggedIn();
    }

    public function render()
    {
        return view('page-builder::components.editable-section', [
            'shouldRender' => $this->shouldBeRender(),
            'buttons' => $this->buttons,
        ]);
    }
}
