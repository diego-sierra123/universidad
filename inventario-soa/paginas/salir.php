<?php
// No manejamos sesión PHP, usamos localStorage
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Saliendo...</title>
</head>
<body>
  <script>
    localStorage.removeItem("token");
    localStorage.removeItem("rol");
    window.location.href = "../paginas/login/login.php";
  </script>
</body>
</html>
