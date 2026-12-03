<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi halaman kedaluwarsa, silakan muat ulang halaman.'], 419);
            }

            $request->session()->regenerateToken();

            return redirect()->back()
                ->withInput($request->except($this->dontFlash))
                ->with('info', 'Sesi halaman baru saja diperbarui otomatis. Silakan klik tombol kirim sekali lagi.');
        });

        $this->renderable(function (HttpExceptionInterface $e, $request) {
            if ($e->getStatusCode() === 419 && !$request->expectsJson()) {
                $request->session()->regenerateToken();

                return redirect()->back()
                    ->withInput($request->except($this->dontFlash))
                    ->with('info', 'Sesi halaman baru saja diperbarui otomatis. Silakan klik tombol kirim sekali lagi.');
            }
        });
    }
}
