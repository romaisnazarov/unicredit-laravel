<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

class BoldTextType extends TextType
{
    public function getView(): ViewTypeDto
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return new ViewTypeDto(
            'various-content::chunks.information.types.bold-text',
            $data
        );
    }
}
