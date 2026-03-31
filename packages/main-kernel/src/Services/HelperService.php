<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

final class HelperService
{
    public static function response(bool $isSuccess = true, mixed $data = [], string $message = '', int $code = 200, Exception $e = null): JsonResponse
    {
        if ($e) {
            Log::critical('Response', ['message' => $e->getMessage(), 'trace' => $e->getTrace()]);
        }

        return new JsonResponse(
            data: [
                'success' => $isSuccess,
                'data' => $data,
                'message' => $message
            ],
            status: $code
        );
    }
}
