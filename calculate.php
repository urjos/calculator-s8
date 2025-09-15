<?php
session_start();

function calc(string $expresion)
{
  $expresion = preg_replace_callback('/(\d+(?:\.\d+)?)\s*\^\s*(\d+(?:\.\d+)?)/', function ($m) {
    return 'pow(' . $m[1] . ',' . $m[2] . ')';
  }, $expresion);

  if (preg_match('/[^0-9+\-*\/().,pow ]/', $expresion)) {
    return null;
  }

  try {
    $result = eval('return ' . $expresion . ';');
    if (is_infinite($result)) return 'Infinity';
    if (is_nan($result)) return 'Undefined';
    return $result;
  } catch (DivisionByZeroError $e) {
    return 'Infinity';
  } catch (Throwable $e) {
    return null;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $newExpr = $_POST['newExpr'] ?? '';

  $result = calc($newExpr);

  if ($result === null) {
    $_SESSION['error'] = "Expresión inválida.";
  } else {
    $_SESSION['result'] = $result;
  }

  header("Location: index.php");
  exit;
}
