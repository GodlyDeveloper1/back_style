<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
    public function render($request, Throwable $exception)
    {
        // Check if the exception is an HTTP Exception and if the status code is 500
        if ($exception instanceof HttpException && $exception->getStatusCode() == 500) {
            $appUrl = env('APP_URL');
            return redirect()->to($appUrl . '/500');
            if ($statusCode == 404) {
                return redirect()->to($appUrl . '/404');
            }
        }

        // For other exceptions, use the default exception handling
        return parent::render($request, $exception);
    }
}
