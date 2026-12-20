<?php

declare (strict_types=1);

use Framework\Http;

function e(mixed $value): string
{
  return htmlspecialchars((string) $value);
}

function redirectTo(string $path)
{
  header("Location: {$path}");
  http_response_code(Http::REDIRECT_STATUS_CODE);
  exit;
}

function calculateSumForColumnInArray(array $data, string $column)
{
  return array_sum(array_column($data, $column));
}

function calculatePercent (float $amount, float $sum)
{
  $percent = ($amount*100)/$sum;
  
  return round($percent, 1);
}

function setStartAndEndDay()
{
  $period = $_POST['period'] ?? str_replace('-', ' ', $_GET['period'] ?? 'current month');

  switch ($period) {
    case 'current month':
      $_SESSION['start_date'] = date('Y-m-01');
      $_SESSION['end_date'] = date('Y-m-d');
      $_SESSION['current_month_selected'] = true;
      break;

    case 'previous month':
      $_SESSION['start_date'] = (new DateTime('first day of last month'))->format('Y-m-d');
      $_SESSION['end_date']   = (new DateTime('last day of last month'))->format('Y-m-d');
      $_SESSION['previous_month_selected'] = true;
      break;

    case 'current year':
      $_SESSION['start_date'] = date('Y-01-01'); 
      $_SESSION['end_date'] = date('Y-m-d');
      $_SESSION['current_year_selected'] = true;
      break;

    case 'non standard':
      $startDate = $_POST['start_date'] ?? null;
      $endDate = $_POST['end_date'] ?? null;
      
       if (
          !isValidDate($startDate)
          || !isValidDate($endDate)
          || $startDate > $endDate
      ) {
          throw new \Framework\Exceptions\ValidationException([
              'date' => ['Invalid date range']
          ]);
      }

      $_SESSION['start_date'] = $startDate;
      $_SESSION['end_date'] = $endDate;
      $_SESSION['non_standard_selected'] = true;

      break;
  }

  function isValidDate(mixed $value): bool
  {
      if (!is_string($value)) {
          return false;
      }

      if (!preg_match('/^\d{4}-\d{2}-\d{2}\z/', $value)) {
          return false;
      }

      $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

      return $date !== false
          && $date->format('Y-m-d') === $value;
  }

}

function dd(mixed $value) {
  echo "<pre>";
  var_dump($value);
  echo "</pre>";
  die();
}
