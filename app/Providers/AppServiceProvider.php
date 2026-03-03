<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use App\Policies\EventPolicy;
use Illuminate\Support\Facades\Gate;
use App\Console\Commands\SendEventReminders;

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
        Gate::policy(Event::class,EventPolicy::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by( //60 per min
	            $request->user()?->id ?: $request->ip()
	          );
        });

        $this->Commands([
            SendEventReminders::class
        ]);

    }
}
