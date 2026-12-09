<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Validator;
use Framework\Rules\{RequiredRule, EmailRule, MinRule, MatchRule};

class ValidatorService {
  private Validator $validator;

  public function __construct()
  { 
    $this->validator = new Validator();

    $this->validator->add("required", new RequiredRule());
    $this->validator->add("email", new EmailRule());
    $this->validator->add("min", new MinRule());
    $this->validator->add("match", new MatchRule());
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
}