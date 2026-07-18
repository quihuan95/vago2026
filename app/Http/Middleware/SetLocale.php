<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale')
            ?? $request->session()->get('locale')
            ?? config('conference.default_locale', config('app.locale'));

        $allowed = config('conference.locales', ['en', 'vi']);

        if (! in_array($locale, $allowed, true)) {
            abort(404);
        }

        app()->setLocale($locale);
        $request->session()->put('locale', $locale);

        return $next($request);
    }
}
