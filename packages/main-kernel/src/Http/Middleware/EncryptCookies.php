<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * Имена куки, которые не должны быть зашифрованы.
     *
     * @var array<int, string>
     */
    protected $except = [
        'cookie_answer',
        'warning_info_closed',
        'warning_info_showed',
    ];
}
