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

    $this->checkUserCategories($transaction, $formData);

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

  public function checkUserCategories (string $transaction, array $formData)
  {
    $categoryId = (int) ($transaction === 'income' ? $formData['category'] : $formData['expense_categories']);

    $check = $this->db->query("SELECT 1 FROM {$transaction}s_category_assigned_to_users WHERE id = :id AND user_id = :user_id",
    [
      'id' => $categoryId,
      'user_id' => $_SESSION['user']
    ]);

    if (!$check->count()) {
        redirectTo('/');
        exit();
    }

    if ($transaction === 'expense') {
      $payment_method_id = $formData['payment_methods'];

      $check_payment = $this->db->query("SELECT 1 FROM payment_methods_assigned_to_users WHERE id = :id AND user_id = :user_id",
      [
        'id' => $payment_method_id,
        'user_id' => $_SESSION['user']
      ]);

      if (!$check_payment->count()) {
        redirectTo('/');
        exit();
      }
    }
  }

  public function getUserTransactions()
  {
    $summaries = ['income' => [], 'expense' => []];

    if (isset($_SESSION['startDate'])) {
      $startDate = $_SESSION['startDate'];
      unset($_SESSION['startDate']);
    } else {
      $startDate = date('Y-m-01');
    }

    if (isset($_SESSION['endDate'])) {
      $endDate = $_SESSION['endDate'];
      unset($_SESSION['endDate']);
    } else {
      $endDate = date('Y-m-d');
    }

    foreach (array_keys($summaries) as $transaction) {

      $summaries[$transaction] = $this->db->query("SELECT ".$transaction."s_category_assigned_to_users.name AS category_name, ".$transaction."s_category_assigned_to_users.id AS category_id,"." SUM(".$transaction."s.amount) AS total_amount FROM ".$transaction."s LEFT JOIN ".$transaction."s_category_assigned_to_users ON ".$transaction."s.".$transaction."_category_assigned_to_user_id=".$transaction."s_category_assigned_to_users.id WHERE ".$transaction."s.date_of_".$transaction." BETWEEN :start_date AND :end_date AND ".$transaction."s.user_id=:user_id
      GROUP BY category_name
      ORDER BY total_amount DESC", 
      [
        "start_date" => $startDate,
        "end_date" => $endDate,
        "user_id" => $_SESSION['user']
      ])->findAll();

    }

     return $summaries;
  }

  public function getTransactionDetails()
  {
    $details = ['income' => [], 'expense' => []];

    if (isset($_SESSION['startDate'])) {
      $startDate = $_SESSION['startDate'];
      unset($_SESSION['startDate']);
    } else {
      $startDate = date('Y-m-01');
    }

    if (isset($_SESSION['endDate'])) {
      $endDate = $_SESSION['endDate'];
      unset($_SESSION['endDate']);
    } else {
      $endDate = date('Y-m-d');
    }

    foreach(array_keys($details) as $transaction) {

      $payment_method_name = '';
      $payment_methods_joined = '';

      if ($transaction === 'expense') {
        $payment_method_name = 'payment_methods_assigned_to_users.name AS payment,';
        $payment_methods_joined = 'INNER JOIN payment_methods_assigned_to_users ON expenses.payment_method_assigned_to_user_id=payment_methods_assigned_to_users.id';
      }

      $stmt = $this->db->query("SELECT {$transaction}_category_assigned_to_user_id AS category_id,
        date_of_{$transaction} AS date, amount, {$payment_method_name} {$transaction}_comment AS comment FROM {$transaction}s {$payment_methods_joined}
        WHERE {$transaction}s.user_id = :user_id AND date_of_{$transaction} BETWEEN :start AND :end
        ORDER BY date_of_{$transaction}",
        [
          "start" => $startDate,
          "end" => $endDate,
          "user_id" => $_SESSION['user']
        ]);

      foreach ($stmt->findAll() as $row) {
        $details[$transaction][$row['category_id']][] = $row;
      }    
    }

    return $details;
  }
}