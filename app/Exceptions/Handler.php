<?php

namespace App\Exceptions;

use App\Services\AdminErrorNotifier;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Intercepta la respuesta de error HTTP para capturar el diagnóstico completo
     * y notificar automáticamente a los administradores (tipo de error, URL y solución sugerida).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $e)
    {
        // Pre-capturar diagnóstico antes de renderizar la vista Blade de error
        if (!($e instanceof ValidationException)) {
            try {
                $prelimStatus = $this->isHttpException($e)
                    ? $e->getStatusCode()
                    : ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404
                        : ($e instanceof \Illuminate\Auth\Access\AuthorizationException ? 403
                            : ($e instanceof \Illuminate\Auth\AuthenticationException ? 401
                                : ($e instanceof \Illuminate\Session\TokenMismatchException ? 419 : 500))));

                if ($prelimStatus >= 400 && $prelimStatus !== 422) {
                    AdminErrorNotifier::captureAndNotify($e, $request, $prelimStatus);
                }
            } catch (\Throwable $ignore) {
                // Nunca impedir el renderizado de la página de error
            }
        }

        return parent::render($request, $e);
    }
}
