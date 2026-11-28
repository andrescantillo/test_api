<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;
use App\Helpers\LogActivity;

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

  public function render($request, Throwable $exception)
  {
    if ($request->wantsJson() || $request->is('api/*')) {   //add Accept: application/json in request
      return $this->handleApiException($exception);
    }

    return parent::render($request, $exception);
  }

  private function handleApiException(Throwable $exception)
  {

    if ($exception instanceof HttpResponseException) {
      return $exception->getResponse();
    }

    $oException = $this->prepareException($exception);

    $statusCode = 500;
    $errors = config('app.debug') ? $exception->getMessage() : 'Whoops, looks like something went wrong';

    if ($oException instanceof AuthenticationException) {
      $statusCode = 401;
      $errors = 'Unauthenticated';
    }

    if ($oException instanceof ValidationException) {
      $statusCode = 422;
      $errors = $oException->errors();
    }

    if ($oException instanceof HttpExceptionInterface) {
      $statusCode = $oException->getStatusCode();
      $errors = $statusCode == 404 ? 'The record was not found' : $oException->getMessage();
    }

    return $this->customApiResponse($exception, $statusCode, $errors);
  }


  private function customApiResponse(Throwable $exception, $statusCode, $errors)
  {
    $messages = [
      401 => 'Unauthorized',
      403 => 'Forbidden',
      404 => 'Not Found',
      405 => 'Method Not Allowed',
      409 => 'Conflict',
      422 => 'The given data was invalid',
      429 => 'Too Many Requests',
    ];

    $response = [];

    $response['status'] = 'Error';
    $response['message'] = $messages[$statusCode] ?? 'Server error';
    $response['data'] = null;
    $response['errors'] = $errors;
    $response['code'] = $statusCode;

    if (config('app.debug') && $statusCode >= 500) {
      $response['trace'] = $exception->getTrace();
    }

    LogActivity::addToLog($response['message'], 'false', '', '', $exception->getMessage() . " - Code: {$statusCode}");

    return response()->json($response, $statusCode);
  }
}
