<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Validator;
use Framework\Rules\{RequiredRule, EmailRule, MinRule, MatchRule, LengthMaxRule, NumberRule, DateRule, AmountRangeRule, DateRangeRule};

class ValidatorService {
  private Validator $validator;

  public function __construct()
  { 
    $this->validator = new Validator();

    $this->validator->add("required", new RequiredRule());
    $this->validator->add("email", new EmailRule());
    $this->validator->add("min", new MinRule());
    $this->validator->add("match", new MatchRule());
    $this->validator->add("lengthMax", new LengthMaxRule());
    $this->validator->add("number", new NumberRule());
    $this->validator->add("date", new DateRule());
    $this->validator->add("amountRange", new AmountRangeRule());
    $this->validator->add("dateRange", new DateRangeRule());
  }

  public function validateRegister(array $formData)
  {
    $this->validator->validate($formData, [
      'username' => ['required', 'min:5'],
      'email' => ['required', 'email'],
      'password' => ['required', 'min:5'],
      'repeat_password' => ['required', 'match:password'],
      'agreement' => ['required']
    ]);
  }

  public function validateLogin(array $formData)
  {
    $this->validator->validate($formData, [
      'username' => ['required'],
      'password' => ['required']
    ]);
  }

  public function validateTransaction(array $formData)
  {
    $this->validator->validate($formData, [
      'amount' => ['number', 'amountRange:999999.99', 'required'],
      'date' => ['required', 'date:Y-m-d', 'dateRange:2020-01-01'],
      'comment' => ['lengthMax:255']
    ]);
  }
}