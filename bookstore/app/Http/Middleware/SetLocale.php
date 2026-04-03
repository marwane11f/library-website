<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale'));
        
        // Validate locale
        if (!in_array($locale, ['en', 'ar', 'fr', 'es'])) {
            $locale = config('app.locale');
        }
        
        App::setLocale($locale);
        
        // Set direction for RTL languages
        $rtlLocales = ['ar'];
        $direction = in_array($locale, $rtlLocales) ? 'rtl' : 'ltr';
        view()->share('locale', $locale);
        view()->share('direction', $direction);
        
        return $next($request);
    }
}
