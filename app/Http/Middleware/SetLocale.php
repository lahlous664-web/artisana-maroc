<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $closure): Response
    {
        $supported = ['fr', 'ar'];

        $locale = session('locale', config('app.locale', 'fr'));
        if (!in_array($locale, $supported, true)) {
            $locale = 'fr';
        }

        app()->setLocale($locale);

        return $closure($request);
    }
}