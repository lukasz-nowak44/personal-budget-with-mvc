<?php

namespace Framework\Rules;

use Framework\Contracts\RuleInterface;
use InvalidArgumentException;

class AmountRangeRule implements RuleInterface
{
  public function validate(array $formData, string $field, array $params): bool {
    
      if (empty($params[0])) {
          throw new InvalidArgumentException(
              'Maximum amount not specified'
          );
      }

      $amount = $formData[$field] ?? '';

      if (!is_string($amount)) {
          return false;
      }

      if (!preg_match('/^\d{1,6}(?:\.\d{1,2})?\z/', $amount)) {
          return false;
      }

      return bccomp($amount, '0', 2) === 1
          && bccomp($amount, $params[0], 2) <= 0;
  }

  public function getMessage(array $formData, string $field, array $params): string
  {
    return "The amount is out of allowed range (0.01 - {$params[0]})";
  }

}