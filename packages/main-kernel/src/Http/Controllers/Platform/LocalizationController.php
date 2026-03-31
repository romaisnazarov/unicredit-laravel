<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Controllers\Platform;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Tech\MainKernel\Http\Controllers\Controller;
use Tech\MainKernel\Services\HelperService;

final class LocalizationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'locale' => 'required|string'
        ]);

        $session = $request->session();

        $session->put('locale', $data['locale']);
        App::setLocale($session->get('locale'));

        return HelperService::response(data: ['locale' =>  $session->get('locale')]);
    }
}
