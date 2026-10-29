<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
//use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;
//use Exception;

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

    /**
    * Report or log an exception.
    *
    * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
    *
    * @param  \Exception  $e
    * @return void
    */
    /*
    public function report(Throwable $e)
    {
        parent::report($e);
    }
    */
    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */


    /**
    * Render an exception into an HTTP response.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  \Exception  $e
    * @return \Illuminate\Http\Response
    */
    /*
    public function render($request, Throwable $e)
    {
        if ($e instanceof ModelNotFoundException) {
            return response()->json(['error' => false, 'message' => 'Data not found.'], 500);
        }

        return parent::render($request, $e);
    }
    */

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
