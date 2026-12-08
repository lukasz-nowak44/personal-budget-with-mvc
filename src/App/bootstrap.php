<?php

declare(strict_types=1);

require __DIR__ . "/../../vendor/autoload.php";
require __DIR__ . '/functions.php';

use Framework\App;
use App\config\Paths;

use function App\config\registerRoutes;

$app = new App(Paths::SOURCE . "app/container-definitions.php");

registerRoutes($app);

return $app;