<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if locale is passed in query string
        if ($request->has('locale')) {
            $locale = $request->get('locale');
            if (in_array($locale, ['en', 'hi', 'bn'])) {
                session(['locale' => $locale]);
                app()->setLocale($locale);
            }
        }
        // Check if locale is in session
        elseif (session()->has('locale')) {
            app()->setLocale(session('locale'));
        }
        // Check localStorage via cookie or use browser preference
        else {
            $locale = $request->cookie('locale', config('app.locale'));
            if (in_array($locale, ['en', 'hi', 'bn'])) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
