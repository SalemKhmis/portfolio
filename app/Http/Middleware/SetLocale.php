<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('portfolio.locales', []));
        $locale = $request->route('locale');

        if (is_string($locale)) {
            if (! in_array($locale, $supported, true)) {
                abort(404);
            }

            App::setLocale($locale);
            URL::defaults(['locale' => $locale]);

            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        return $next($request);
    }
}
