<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Carbon;

class PublicAuthService
{
    public function __construct(
        protected Carbon    $carbon,
        protected Encrypter $encrypter,
    ) {
    }

    public function makeEncrypt(array $data, int $minutes = 30): string
    {
        return $this->encrypter->encrypt([
            'd' => $data,
            'exp_at' => $this->carbon->now()->addMinutes($minutes)->timestamp
        ]);
    }

    public function checkExpiredAndGetData(string $token): ?array
    {
        $decrypted = $this->encrypter->decrypt($token);

        if (isset($decrypted['exp_at']) && $this->carbon->now()->timestamp <= $decrypted['exp_at']) {
            return $decrypted['d'];
        }

        return null;
    }

    public function linkWithEncrupted(string $url, array $data, int $minutes = 30): string
    {
        return $url.'?'.http_build_query(['tt' => $this->makeEncrypt($data, $minutes)], '', '&');
    }

    public function linkWithEncruptedUserId(string $url, int $userId): string
    {
        return $this->linkWithEncrupted($url, ['u_id' => $userId]);
    }
}
