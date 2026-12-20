<?php

declare(strict_types=1);

namespace App\Middleware;

use Framework\Contracts\MiddlewareInterface;
use Framework\Exceptions\{ValidationException, DatabaseTransactionException};

class ValidationExceptionMiddleware implements MiddlewareInterface
{
  public function process(callable $next)
  {
    try {
      $next();
    } catch (ValidationException $e) {
      $excludedFields = ['password', 'repeat_password'];
      $formattedFormData = array_diff_key($_POST, array_flip($excludedFields));

      $_SESSION['errors'] = $e->errors;
      $_SESSION['oldFormData'] = $formattedFormData;

      $referer = $_SERVER['HTTP_REFERER'];
      redirectTo($referer);
    } catch (DatabaseTransactionException $e) {
      $_SESSION['errors'] = ['database' => [$e->getMessage()]];

      $referer = $_SERVER['HTTP_REFERER'] ?? '/';
      redirectTo($referer);
    }
  }
}