<?php

declare(strict_types=1);

namespace App\config;

use Framework\App;
use App\Controllers\{HomeController, AuthController};

function registerRoutes(App $app) {
  $app->get('/', [HomeController::class, 'home']);
  $app->get('/login', [AuthController::class, 'loginView']);
  $app->post('/login', [AuthController::class, 'login']);
  $app->get('/register', [AuthController::class, 'registerView']);
  $app->post('/register', [AuthController::class, 'register']);
}