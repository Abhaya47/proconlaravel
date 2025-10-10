<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        //
        RateLimiter::for('api', function(Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip())->response(function(){
                return response("Aee Man Chill", 429);
            });
        });

        RateLimiter::for('resource-not-found', function (Request $request) {

        });

        RateLimiter::for('Unauthorized', function (Request $request) {
            return [
                Limit::perMinute(100),
                Limit::perMinute(10)->by($request->input('email'))->response(function(){
                    return response("Check your eyes, memory or fix your ways",429);
                }),
            ];
        });



    }
}
