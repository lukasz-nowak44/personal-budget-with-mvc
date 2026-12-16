<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;

class TransactionService
{
  public function __construct(private Database $db)
  {
  }

  public function getUserCategories(string $transaction)
  {
   
    if (!in_array($transaction, ['income', 'expense'], true)) {
        redirectTo("/");
        exit();
    }

    $user_id = $_SESSION['user'];
    $types_of_options = ['expenses_category','payment_methods']; 
    $user_categories = []; 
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

  public function create(string $transaction, array $formData)
  {
    if (!in_array($transaction, ['income', 'expense'], true)) {
        redirectTo("/");
        exit();
    }

    $formattedDate = "{$formData['date']} 00:00:00";
    $payment_column_name = '';
    $payment_variable_name = '';
    $id_category = $formData['category'];
    $id_payment_method = '';

    if ($transaction === 'expense') {
      $id_category = $formData['expense_categories'];
      $id_payment_method = $formData['payment_methods'];
      $payment_column_name = ', payment_method_assigned_to_user_id';
      $payment_variable_name = ', :id_payment_method';
    }

    $this->db->query(
      "INSERT INTO ".$transaction."s (user_id, ".$transaction."_category_assigned_to_user_id, amount, date_of_".$transaction.", ".$transaction."_comment".$payment_column_name.") VALUES (:user_id, :id_category, :amount, :date, :comment".$payment_variable_name.")",
      [
        'user_id' => $_SESSION['user'],
        'id_category' => $id_category,
        'amount' => $formData['amount'],
        'date' => $formattedDate,
        'comment' => $formData['comment'],
        ...($id_payment_method ? ['id_payment_method' => $id_payment_method] : [])
      ]
    );

    $_SESSION['transaction_added'] = true;
  }

}