<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder\Editable;

use Illuminate\Support\Collection;

interface EditableSectionContract
{
    /**
     * @return Collection<EditableButtonContract>|null
     */
    public function editableButtons(): ?Collection;
}
