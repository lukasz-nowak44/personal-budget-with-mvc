<?php

namespace Framework\Rules;

use Framework\Contracts\RuleInterface;
use InvalidArgumentException;

class AmountRangeRule implements RuleInterface
{
  public function validate(array $formData, string $field, array $params): bool
  {
    if(empty($params[0])) {
      throw new InvalidArgumentException('Maximum amount not specified');
    }  

    $maxAmount = $params[0];
    $amount = str_replace(',', '.', trim($formData[$field] ?? ''));
    $roundedAmount = (float) bcdiv((string) $amount, '1', 2);

    return ($roundedAmount <= $maxAmount) && ($roundedAmount > 0);
  }

  public function getMessage(array $formData, string $field, array $params): string
  {
    return "The amount is out of allowed range (0.01 - {$params[0]})";
  }


}