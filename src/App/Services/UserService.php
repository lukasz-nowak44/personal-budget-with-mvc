<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;
use Framework\Exceptions\{ValidationException, DatabaseTransactionException};

class UserService
{
  public function __construct(private Database $db)
  {
  }

  public function isEmailTaken(string $email)
  {
    $emailCount = $this->db->query(
      "SELECT COUNT(*) FROM users WHERE email = :email",
      [
        'email' => $email
      ]
    )->count();

    if ($emailCount > 0) {
      throw new ValidationException(['email' => ['Email taken']]);
    }
  }

  public function isUsernameTaken(string $username): void
  {
    $user = $this->db->query(
      "SELECT id FROM users WHERE username=:username",
      ['username' => $username]
    )->find();

    if ($user) {
      throw new ValidationException([
        'username' => ['Username already taken']
      ]);
    }
  }

  public function create(array $formData)
  {
    $password = password_hash($formData['password'], PASSWORD_DEFAULT);

    try {

      $this->db->beginTransaction();

      $this->db->query(

        "INSERT INTO users (username, password, email) VALUES (:username, :password, :email);",
        [
          'username' => $formData['username'],
          'password' => $password,
          'email' => $formData['email']
        ]

      );

      $userId = $this->db->id();

      foreach (['incomes', 'expenses'] as $t)
      {
        $this->db->query("INSERT INTO {$t}_category_assigned_to_users (name, user_id)
        SELECT name, :user_id FROM {$t}_category_default", 
        [
          'user_id' => $userId
        ]);
      }
      
      $this->db->query("INSERT INTO payment_methods_assigned_to_users (name, user_id)
      SELECT name, :user_id FROM payment_methods_default",
      [
        'user_id' => $userId
      ]);

      $this->db->commit();

    } catch (\Throwable $error) {

      if($this->db->inTransaction()){
        $this->db->rollBack();
      }

      throw new DatabaseTransactionException('Registration failed, try again later.');

    }

    session_regenerate_id();

    $_SESSION['user'] = $userId;
    $_SESSION['username'] = $formData['username'];

  }

  public function login(array $formData)
  {
    $user = $this->db->query("SELECT * FROM users WHERE username = :username", [
      'username' => $formData['username']
    ])->find();

    $passwordMatch = password_verify($formData['password'], $user['password'] ?? '');

    if (!$user || !$passwordMatch) {
      throw new ValidationException(['password' => ['Invalid credentials']]);
    }

    session_regenerate_id();

    $_SESSION['user'] = $user['id'];
    $_SESSION['username'] = $user['username'];
  }

  public function logout()
  {
    session_destroy();

    $params = session_get_cookie_params();

    setcookie(
      'PHPSESSID',
      '',
      time() - 3600,
      $params['path'],
      $params['domain'],
      $params['secure'],
      $params['httponly']
    );
  }
}