<?php

namespace app\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        // Get the locale from the session (default to 'en' if not set)
        $locale = Session::get('locale', 'en');

        // Set the application locale
        App::setLocale($locale);

        $timezone = auth()->user()?->tenant?->settings['timezone'] ?? config('app.timezone', 'UTC');

        if (!in_array($timezone, timezone_identifiers_list(), true)) {
            $timezone = config('app.timezone', 'UTC');
        }

        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        // Continue the request
        return $next($request);
    }
}
