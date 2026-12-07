<?php

declare (strict_types=1);

function e(mixed $value): string
{
  return htmlspecialchars((string) $value);
}

function dd(mixed $value) {
  echo "<pre>";
  var_dump($value);
  echo "</pre>";
  die();
}