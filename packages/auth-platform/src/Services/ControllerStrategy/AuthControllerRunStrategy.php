<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services\ControllerStrategy;

use Orchid\Platform\Http\Controllers\Controller;

interface AuthControllerRunStrategy
{
    public function run(Controller $controller): void;
}
