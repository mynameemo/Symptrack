<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use RealRashid\SweetAlert\Facades\Alert;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use App\Http\Responses\LoginResponse as CustomLoginResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        
    $this->app->bind(LoginResponse::class, CustomLoginResponse::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Website help assistant: cap daily usage so it stays within the Gemini quota and any bill stays small.
        RateLimiter::for('assistant', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return [
                // Site-wide cap: at most 100 assistant questions per day across all visitors,
                // resetting at midnight Kenya time (the date is part of the key).
                Limit::perDay(100)->by('assistant-site:' . now('Africa/Nairobi')->toDateString())->response(fn () => response()->json([
                    'success' => false,
                    'message' => "The assistant has answered all the questions it can for today. Please visit the FAQ or Contact page, or try again tomorrow.",
                ], 429)),
                Limit::perMinute(6)->by('assistant-min:' . $key)->response(fn () => response()->json([
                    'success' => false,
                    'message' => "You're sending messages quickly. Please wait a moment and try again.",
                ], 429)),
                Limit::perDay(60)->by('assistant-day:' . $key)->response(fn () => response()->json([
                    'success' => false,
                    'message' => "You've reached today's question limit. Please visit the FAQ or Contact page for more help.",
                ], 429)),
            ];
        });

        if (request()->is('admin') || request()->is('admin/*')) {
                // Disable SweetAlert on all Backpack pages
    }

    }
}
