<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Traits;

use Illuminate\Database\Eloquent\Model;

trait DeleteRepo
{
    public function delete(string|Model $item): ?bool
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }
}
