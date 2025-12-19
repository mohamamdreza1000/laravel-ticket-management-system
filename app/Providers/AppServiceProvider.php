<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Observers\TicketObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * I only deal with integers not string numbers so I need to be sure we have x64 php
         * I also need to check for required extensions.
         */
        if (
            PHP_INT_SIZE < 8 ||
            extension_loaded('mbstring') === false ||
            extension_loaded('intl') === false
        ) {
            throw new HttpException(500);
        }

        RateLimiter::for(
            'unified',
            function (Request $request): Limit {
                $decay = $attempts = 1;

                if (
                    Str::endsWith(
                        $request->route()->getName(),
                        ['home', '.show', '.index', '.create', '.edit', '.manage',]
                    ) === true
                ) {
                    $decay = 120;
                } elseif (
                    Str::endsWith(
                        $request->route()->getName(),
                        ['.update-all', '.update', '.store', '.destroy',]
                    ) === true
                ) {
                    $decay = 30;
                } elseif (
                    Str::endsWith(
                        $request->route()->getName(),
                        ['.perform', '.send', '.resend',]
                    ) === true
                ) {
                    $decay = 10;
                }

                return Limit::perMinutes($attempts, $decay)->by($request->ip() . '|' . $request->route()->getName());
            }
        );

        // Let's observe.
        Ticket::observe(TicketObserver::class);
    }
}
