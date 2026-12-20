<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;
use App\Services\{ValidatorService, UserService};

class AuthController {
  public function __construct(private TemplateEngine $view, private ValidatorService $validatorService, private UserService $userService)
  {
  }

  public function registerView() {
    echo $this->view->render("registration.php");
  }

  public function register() {
    $this->validatorService->validateRegister($_POST);

    $this->userService->isEmailTaken($_POST['email']);
    $this->userService->isUsernameTaken($_POST['username']);

    $this->userService->create($_POST);

    redirectTo('/registration-confirmation');
  }

  public function registrationConfirmation()
  {
    echo $this->view->render("registration-confirmation.php");
  }

  public function loginView() {
    echo $this->view->render("index.php");
  }

  public function login() {
    $this->validatorService->validateLogin($_POST);

    $this->userService->login($_POST);

    redirectTo('/');
  }

  public function logout()
  {
    $this->userService->logout();

    redirectTo('/login');
  }

  public function terms()
  {
    echo $this->view->render("terms.php");
  }

}