<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ensure our finfo polyfill (if needed) is loaded early so vendor code
        // that references the global finfo class doesn't fail.
        $polyfill = app_path('Support') . DIRECTORY_SEPARATOR . 'FinfoPolyfill.php';
        if (file_exists($polyfill)) {
            require_once $polyfill;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower((string) $request->input('email', ''));

            return [
                Limit::perMinute(5)->by('login-ip:' . $request->ip()),
                Limit::perMinute(5)->by('login-email:' . ($email !== '' ? $email : $request->ip())),
            ];
        });

        RateLimiter::for('registration', fn (Request $request) => Limit::perHour(5)->by($request->ip()));
        RateLimiter::for('ai-chat', fn (Request $request) => Limit::perMinute(5)->by(
            $request->user() ? 'user:' . $request->user()->getAuthIdentifier() : 'ip:' . $request->ip()
        ));
        RateLimiter::for('uploads', fn (Request $request) => Limit::perHour(10)->by(
            $request->user() ? 'user:' . $request->user()->getAuthIdentifier() : 'ip:' . $request->ip()
        ));

        // Register a fallback MIME guesser based on file extension to avoid
        // Symfony\Mime\MimeTypes throwing a LogicException when the
        // php_fileinfo extension is not available in the web SAPI.
        try {
            if (class_exists(\Symfony\Component\Mime\MimeTypes::class) && class_exists(\App\Mime\ExtensionMimeTypeGuesser::class)) {
                \Symfony\Component\Mime\MimeTypes::getDefault()->registerGuesser(new \App\Mime\ExtensionMimeTypeGuesser());
            }
        } catch (\Throwable $e) {
            // Best-effort: don't break the app boot if registering fails
            logger('mime-fallback-register-error: '.$e->getMessage());
        }
    }
}
