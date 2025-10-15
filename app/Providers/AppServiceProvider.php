<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Points;
use App\Models\User;
use App\Models\WholeList;
use App\Policies\CommentPolicy;
use App\Policies\PointsPolicy;
use App\Policies\WholeListPolicy;
use App\Services\UserService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(WholeList::class, WholeListPolicy::class);

        Gate::policy(Points::class, PointsPolicy::class);
        Gate::define('delete-post', function ($user, $ownerId) {
            return $user->id === $ownerId;
        });

        Gate::policy(Comment::class, CommentPolicy::class);


        RateLimiter::for('api', function(Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip())->response(function(){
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
