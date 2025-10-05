<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4" style="width: 400px;">
    <h3 class="text-center mb-4">Iniciar Sesión</h3>
    <form id="loginForm">
      <div class="mb-3">
        <label for="gmail" class="form-label">Correo</label>
        <input type="email" id="gmail" name="gmail" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="contrasena" class="form-label">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="rol" class="form-label">Rol</label>
        <select id="rol" name="rol" class="form-select">
          <option value="admin">Admin</option>
          <option value="empleado">Empleado</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-100">Ingresar</button>
    </form>
    <div id="mensaje" class="mt-3 text-center text-danger"></div>
  </div>

  <script>
    document.getElementById("loginForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      const gmail = document.getElementById("gmail").value;
      const contrasena = document.getElementById("contrasena").value;
      const rol = document.getElementById("rol").value;

      try {
        const response = await fetch("http://localhost/problema/inventario-soa/elapi/api.php?accion=login", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ gmail, contrasena, rol })
        });

        const data = await response.json();

        if (response.ok && data.token) {
          localStorage.setItem("token", data.token);
          localStorage.setItem("rol", rol); // guardamos el rol seleccionado
          window.location.href = "../articulo/select.php"; 
        } else {
          document.getElementById("mensaje").innerText = data.Error || "Credenciales incorrectas";
        }
      } catch (err) {
        document.getElementById("mensaje").innerText = "Error de conexión con la API";
      }
    });
  </script>
</body>
</html>
