<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;

class TransactionController {

  public function __construct(private TemplateEngine $view) 
  {   
  }

  public function transactionView()
  {
    echo $this->view->render('transaction.php');
  }

  public function balanceView()
  {
    echo $this->view->render('balance.php');
  }

  public function settingsView()
  {
    echo $this->view->render('settings.php');
  }

}