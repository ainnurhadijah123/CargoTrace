<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai reverse proxy cloud (Railway, load balancer) agar mendeteksi protokol HTTPS
        $middleware->trustProxies(at: '*');

        // Mendaftarkan alias middleware 'role'
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // Kecualikan logout dari validasi CSRF agar tidak terjadi error 419 Page Expired
        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Pulihkan error 419 (CSRF Token Mismatch / Page Expired di mobile BFCache / tab lama) secara ramah
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            $isCsrfMismatch = $e instanceof \Illuminate\Session\TokenMismatchException
                || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface && $e->getStatusCode() === 419);

            if ($isCsrfMismatch && ! $request->expectsJson()) {
                if ($request->hasSession()) {
                    $request->session()->regenerateToken();
                }

                $target = match (true) {
                    $request->is('login') => route('login'),
                    $request->is('register') => route('register'),
                    default => url()->previous(),
                };

                return redirect($target)
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('warning', 'Sesi keamanan halaman telah diperbarui karena halaman dibuka dari cache atau terlalu lama tidak aktif. Silakan masuk kembali.');
            }

            return null;
        });
    })->create();