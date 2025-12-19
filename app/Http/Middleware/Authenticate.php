<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, bool $state = true): RedirectResponse|Response
    {
        if (auth()->guard()->check() === $state) {
            return $next($request);
        }

        return $state === true ? redirect()->route('login.show') : redirect()->route('home');
    }
}
