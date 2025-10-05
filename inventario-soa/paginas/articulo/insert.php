<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Artículo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2>Insertar Artículo</h2>
    <form id="insertForm" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input type="text" id="nombre" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Marca</label>
          <input type="text" id="marca" name="marca" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label">Descripción</label>
          <textarea id="descripcion" name="descripcion" class="form-control" required></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor</label>
          <input type="number" id="valor" name="valor" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor Conseguido</label>
          <input type="number" id="valor_conseguido" name="valor_conseguido" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock</label>
          <input type="number" id="stock" name="stock" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Fecha de Vencimiento</label>
          <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Proveedor</label>
          <input type="text" id="proveedor" name="proveedor" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label">Foto</label>
          <input type="file" id="foto" name="foto" class="form-control" accept="image/*" required>
        </div>
      </div>
      <a id="cancelar" class="btn btn-danger mt-3">Cancelar</a>
      <button class="btn btn-success mt-3">Guardar</button>
    </form>
  </div>

  <script>

    const hoy = new Date().toISOString().split("T")[0];
    document.getElementById("fecha_vencimiento").setAttribute("min", hoy);

    const cancelar = document.getElementById("cancelar");

    cancelar.addEventListener("click", () =>{
      window.history.back();
    });

    const token = localStorage.getItem("token");
    if (!token) window.location.href = "../login.php";

    document.getElementById("insertForm").addEventListener("submit", async (e) => {
      e.preventDefault();

      // Creamos un FormData con todos los campos (incluida la imagen)
      const formData = new FormData(document.getElementById("insertForm"));

      try {
        const response = await fetch("http://localhost/problema/inventario-soa/elapi/api.php?accion=articulos", {
          method: "POST",
          headers: {
            "Authorization": "Bearer " + token
            // Importante: NO poner "Content-Type" aquí, fetch lo pone solo con el boundary
          },
          body: formData
        });

        const data = await response.json();
        if (response.ok) {
          alert("Artículo insertado correctamente");
          window.location.href = "select.php";
        } else {
          alert(data.Error || "Error al insertar");
        }
      } catch {
        alert("Error de conexión con la API");
      }
    });
  </script>
</body>
</html>
