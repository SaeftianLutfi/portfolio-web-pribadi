<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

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
        RateLimiter::for('admin-login', function (Request $request) {
            
            $email = $request->input('email');

            $email = is_string($email)
                ? Str::lower(trim($email))
                : '';
            
            $ip = $request->ip() ?? 'unknown';

            return [
                Limit::perMinute(5)->by(
                    'admin-login:email-ip:' .
                    hash('sha256', $email . '|' . $ip)
                ),

                Limit::perMinute(20)->by(
                    'admin-login:ip:' . $ip
                ),

                Limit::perHour(60)->by(
                    'admin-login:ip-hour:' . $ip
                ),
            ];
        });
    }
}
