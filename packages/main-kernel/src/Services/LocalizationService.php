<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use App;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tech\MainKernel\Enums\Language;
use URL;

final readonly class LocalizationService
{
    public function handleRequest(Request $request): Request
    {
        $session = $request->hasSession() ? $request->session() : null;

        if ($session !== null && $session->has('locale')) {
            App::setLocale($session->get('locale'));
        }

        if ($request->headers->has('locale')) {
            if (Language::tryFrom((string) $request->headers->get('locale')) === null) {
                abort(Response::HTTP_ACCEPTED, 'language_not_available');
            }
            App::setLocale((string) $request->headers->get('locale'));
        }

        if ($request->query->has('locale')) {
            App::setLocale((string) $request->query->get('locale'));
        }

        if ($session !== null && $session->get('locale') !== App::getLocale()) {
            $session->put('locale', App::getLocale());
        }

        if ($request->segment(1) && Language::tryFrom($request->segment(1))) {
            app()->setLocale($request->segment(1));

            $isDefaultLang = Language::isDefault($request->segment(1));
            if (!$isDefaultLang) {
                URL::defaults(['locale' => $request->segment(1)]);
            }
        }

        $request->setLocale(App::getLocale());

        return $request;
    }
}
