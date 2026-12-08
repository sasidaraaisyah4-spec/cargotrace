<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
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
        $this->renderable(function (HttpException $exception, Request $request) {
            if (!($exception->getPrevious() instanceof TokenMismatchException) || $request->expectsJson()) {
                return;
            }

            $retryRoutes = [
                'logout' => 'dashboard',
                'dashboard.carriers.store' => 'dashboard.carriers',
                'dashboard.locations.store' => 'dashboard.locations',
                'dashboard.shipments.store' => 'dashboard.shipments.create',
                'dashboard.shipments.tracking' => 'dashboard.shipments',
                'dashboard.shipments.exceptions' => 'dashboard.shipments',
                'dashboard.exceptions.resolve' => 'dashboard.shipments',
                'dashboard.notifications.read' => 'dashboard.notifications',
            ];
            $retryRoute = $retryRoutes[optional($request->route())->getName()] ?? null;
            if ($retryRoute === null) {
                return;
            }

            $isLogout = $request->routeIs('logout');
            $errorKey = $isLogout ? 'logout' : 'expired_form';
            if (!$request->user()) {
                $message = $isLogout
                    ? 'Sesi Anda sudah berakhir. Silakan masuk kembali.'
                    : 'Sesi Anda sudah berakhir. Data belum disimpan. Silakan masuk kembali dan isi ulang formulir.';

                return redirect()->route('login')->withErrors([$errorKey => $message]);
            }

            $message = $isLogout
                ? 'Halaman sebelumnya sudah kedaluwarsa. Klik Keluar lagi untuk mengakhiri sesi.'
                : 'Formulir sebelumnya sudah kedaluwarsa. Data belum disimpan. Buka kembali formulir dan kirim ulang.';

            return redirect()->route($retryRoute)->withErrors([$errorKey => $message]);
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
