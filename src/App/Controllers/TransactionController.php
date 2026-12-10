<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;
use App\Services\TransactionService;

class TransactionController {

  public function __construct(private TemplateEngine $view, private TransactionService $transactionService) 
  {   
  }

  public function transactionView()
  {
    $categories = $this->transactionService->getUserCategories();

    echo $this->view->render('transaction.php', ['categories' => $categories]);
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