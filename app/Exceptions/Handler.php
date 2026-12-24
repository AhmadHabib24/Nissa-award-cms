<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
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

  /**
     * Never expose stack traces on the public site when debug is off.
     */
    public function render($request, Throwable $e)
    {
        if (! config('app.debug') && ! $request->expectsJson()) {
            $status = $e instanceof HttpException ? $e->getStatusCode() : 500;

            if (view()->exists($view = "errors.{$status}")) {
                return response()->view($view, [], $status);
            }

            if ($status >= 500 && view()->exists('errors.500')) {
                return response()->view('errors.500', [], 500);
            }
        }

        return parent::render($request, $e);
    }
}
