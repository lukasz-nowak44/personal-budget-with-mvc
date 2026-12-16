<?php

namespace Framework\Rules;

use Framework\Contracts\RuleInterface;
use InvalidArgumentException, DateTime;

class DateRangeRule implements RuleInterface
{
  public function validate(array $formData, string $field, array $params): bool
  {
    if(empty($params[0])) {
      throw new InvalidArgumentException('The oldest date not specified');
    }  

    $theOldestDate = DateTime::createFromFormat('!Y-m-d', $params[0]);

    $today = new DateTime();

    $date = DateTime::createFromFormat('!Y-m-d', $formData[$field] ?? '');

    return ($theOldestDate <= $date) && ($date <= $today);

  }

  public function getMessage(array $formData, string $field, array $params): string
  {
    return "The date is out of range";
  }

}