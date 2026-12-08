<?php

declare(strict_types=1);

namespace App\Controllers;

use App\config\Paths;
use Framework\TemplateEngine;

Class HomeController {

  public function __construct(private TemplateEngine $view)
  {
  }

  public function home() {
    echo $this->view->render('/home.php', [
      'title' => 'Home page'
    ]);
  } 

}