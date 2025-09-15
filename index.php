<?php

session_start();
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Calculadora de expresiones</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6">
    
    <h1 class="text-2xl font-semibold mb-4 text-gray-400">
      Calculadora de expresiones
    </h1>

    <form id="calcForm" method="POST" action="calculate.php" class="mb-3">
    <input 
      name="newExpr" 
      id="expression" 
      type="text" 
      class="w-full p-3 rounded-lg border border-gray-300 text-xl mb-3 focus:outline-none focus:ring-2 focus:ring-red-500"
    />
    <div class="flex gap-2">
      <button type="reset" class="flex-1 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
        Limpiar
      </button>
      <button type="submit" class="flex-1 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600">
        =
      </button>
    </div>
  </form>


    <!-- para cambiar colores -->
    <?php if (!empty($_SESSION['result'])): ?>
      <div class="mt-3 p-2 rounded bg-red-100 text-red-700 font-medium">
        Resultado: <?= htmlspecialchars($_SESSION['result']) ?>
      </div>
      <?php unset($_SESSION['result']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="mt-3 p-2 rounded bg-red-100 text-cyan-700 font-medium">
        Error: <?= htmlspecialchars($_SESSION['error']) ?>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

  </div>
</body>
</html>
