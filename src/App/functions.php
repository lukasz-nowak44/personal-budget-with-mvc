<?php

declare (strict_types=1);

function e(mixed $value): string
{
  return htmlspecialchars((string) $value);
}

function redirectTo(string $path)
{
  header("Location: {$path}");
  http_response_code(302);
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

function dd(mixed $value) {
  echo "<pre>";
  var_dump($value);
  echo "</pre>";
  die();
}
