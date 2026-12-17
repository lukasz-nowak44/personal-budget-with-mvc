<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;
use App\Services\{TransactionService, ValidatorService};

class TransactionController {

  public function __construct(private TemplateEngine $view, private TransactionService $transactionService, private ValidatorService $validatorService) 
  {   
  }

  public function transactionView()
  {
    $transaction = $_GET['transaction'] ?? '';

    $categories = $this->transactionService->getUserCategories($transaction);

    echo $this->view->render('transaction.php', ['categories' => $categories]);
  }

  public function create()
  {
    $transaction = $_GET['transaction'] ?? '';
    
    $this->validatorService->validateTransaction($_POST);

    $this->transactionService->create($transaction, $_POST);

    redirectTo("/transaction?transaction={$transaction}");
  }

  public function balanceView()
  {
    $summaries = $this->transactionService->getUserTransactions();
    $details = $this->transactionService->getTransactionDetails();

    echo $this->view->render('/balance.php', 
    [
      'summaries' => $summaries,
      'details' => $details
    ]);
  }

  public function settingsView()
  {
    echo $this->view->render('settings.php');
  }

  

}