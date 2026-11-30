<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Read the locale stored in the session and apply it to this request.
     * Falls back to the app.locale config value (en).
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $locale = session('locale', config('app.locale', 'en'));

        if (in_array($locale, ['en', 'id'])) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
