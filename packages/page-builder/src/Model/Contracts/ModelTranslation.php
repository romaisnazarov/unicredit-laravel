<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Contracts;

use Illuminate\Database\Eloquent\Model;

interface ModelTranslation
{
    /**
     * @return null|Model
     * */
    public function fill(array $attributes);
}
