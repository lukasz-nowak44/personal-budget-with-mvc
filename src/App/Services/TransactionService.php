<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;

class TransactionService
{
  public function __construct(private Database $db)
  {
  }

  public function getUserCategories()
  {
    $transaction = $_GET['transaction'] ?? '';
   
    if (!in_array($transaction, ['income', 'expense'], true)) {
        redirectTo("/");
        exit();
    }

    $_SESSION['transaction'] = $transaction;
    $user_id = $_SESSION['user'];
    $types_of_options = ['expenses_category','payment_methods']; 
    $user_categories = []; 
    $expenses_category = []; 
    $payment_methods = [];

    if ($transaction === 'expense') {

      $expense_categories = [];

      foreach ($types_of_options as $type) {

        $sql_user_categories = $this->db->query("SELECT id,name FROM ".$type."_assigned_to_users WHERE user_id=:user_id",
        [
          'user_id' => $user_id
        ])->findAll();

        if ($type === 'expenses_category') {
        
          $expense_categories = $sql_user_categories;

          if (empty($expense_categories)) {

            $_SESSION['categories_error'] = "You don't have any expense categories. Add at least one.";
            redirectTo("/settings");
            exit();
            
          }

        } else {

          $payment_methods = $sql_user_categories;
          if (empty($payment_methods)) {

            $_SESSION['categories_error'] = "You don't have any payment methods. Add at least one.";
            header('Location: settings.php');
            exit();
            
          }

          return [
            'expense_categories' => $expense_categories,
            'payment_methods' => $payment_methods
          ];

        } 
               
      }
      
    } else {

      $sql_user_categories = $this->db->query("SELECT id,name FROM incomes_category_assigned_to_users WHERE user_id=:user_id",
      [
        'user_id' => $user_id
      ])->findAll();

      $user_categories = $sql_user_categories;

      if (empty($user_categories)) {

        $_SESSION['categories_error'] = "You don't have any income categories. Add at least one.";
        header('Location: settings.php');
        exit();
        
      }

      return $user_categories;
    
    }

  }
}