<?php

declare(strict_types=1);

namespace App\config;

use Framework\App;
use App\Controllers\{HomeController, AuthController, TransactionController, ErrorController};
use App\Middleware\{AuthRequiredMiddleware, GuestOnlyMiddleware};

function registerRoutes(App $app) {
  $app->get('/', [HomeController::class, 'home'])->add(AuthRequiredMiddleware::class);
  $app->get('/login', [AuthController::class, 'loginView'])->add(GuestOnlyMiddleware::class);
  $app->post('/login', [AuthController::class, 'login'])->add(GuestOnlyMiddleware::class);
  $app->get('/register', [AuthController::class, 'registerView'])->add(GuestOnlyMiddleware::class);
  $app->post('/register', [AuthController::class, 'register'])->add(GuestOnlyMiddleware::class);
  $app->get('/registration-confirmation', [AuthController::class, 'registrationConfirmation'])->add(AuthRequiredMiddleware::class);
  $app->get('/logout', [AuthController::class, 'logout'])->add(AuthRequiredMiddleware::class);
  $app->get('/terms', [AuthController::class, 'terms'])->add(GuestOnlyMiddleware::class);
  $app->get('/transaction', [TransactionController::class, 'transactionView'])->add(AuthRequiredMiddleware::class);
  $app->post('/transaction', [TransactionController::class, 'create'])->add(AuthRequiredMiddleware::class);
  $app->get('/balance', [TransactionController::class, 'balanceView'])->add(AuthRequiredMiddleware::class);
  $app->post('/balance', [TransactionController::class, 'balanceView'])->add(AuthRequiredMiddleware::class);
  $app->get('/settings', [TransactionController::class, 'settingsView'])->add(AuthRequiredMiddleware::class);
  $app->setErrorHandler([ErrorController::class, 'notFound']);
}