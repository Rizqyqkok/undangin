<?php

namespace App\Providers;

use App\Services\Payment\MidtransGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MidtransGateway::class, fn () => MidtransGateway::fromConfig());
    }

    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Guestbook: 3 wishes / minute and 20 / day per IP per invitation.
        RateLimiter::for('wishes', fn (Request $request) => [
            Limit::perMinute(3)->by('wish-m:'.$request->ip().':'.$request->route('slug')),
            Limit::perDay(20)->by('wish-d:'.$request->ip().':'.$request->route('slug')),
        ]);

        RateLimiter::for('rsvp', fn (Request $request) => [
            Limit::perMinute(5)->by('rsvp:'.$request->ip().':'.$request->route('slug')),
        ]);
    }
}
