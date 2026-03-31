<?php

declare(strict_types=1);

namespace Tech\Monitor\Traits;

use DB;

trait DeleteOnlyLastTrait
{
    public function deleteOnlyLast(string $dc, int $count = 100): bool
    {
        return DB::statement("
                                    DELETE FROM {$this->model->getTable()}
                                    WHERE dc = '{$dc}' and id NOT IN (
                                        SELECT id FROM (
                                            SELECT id
                                            FROM {$this->model->getTable()}
                                            ORDER BY id DESC
                                            LIMIT {$count}
                                        ) as keep
                                    )
                                ");
    }
}
