<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Artículo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2>Actualizar Artículo</h2>
    <form id="updateForm">
      <input type="hidden" id="id_articulo">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input type="text" id="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Marca</label>
          <input type="text" id="marca" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label">Descripción</label>
          <textarea id="descripcion" class="form-control" required></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor</label>
          <input type="number" id="valor" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor Conseguido</label>
          <input type="number" id="valor_conseguido" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock</label>
          <input type="number" id="stock" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Fecha de Vencimiento</label>
          <input type="date" id="fecha_vencimiento" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Proveedor</label>
          <input type="text" id="proveedor" class="form-control" required>
        </div>
      </div>
      <a id="cancelar" class="btn btn-danger mt-3">Cancelar</a>
      <button class="btn btn-warning mt-3">Actualizar</button>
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

    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");

    async function cargarArticulo() {
      try {
        const response = await fetch(`http://localhost/problema/inventario-soa/elapi/api.php?accion=articulos&id=${id}`, {
          headers: { "Authorization": "Bearer " + token }
        });
        const art = await response.json();
        document.getElementById("id_articulo").value = art.id_articulo;
        document.getElementById("nombre").value = art.nombre;
        document.getElementById("descripcion").value = art.descripcion;
        document.getElementById("marca").value = art.marca;
        document.getElementById("valor").value = art.valor;
        document.getElementById("valor_conseguido").value = art.valor_conseguido;
        document.getElementById("stock").value = art.stock;
        document.getElementById("fecha_vencimiento").value = art.fecha_vencimiento;
        document.getElementById("proveedor").value = art.proveedor;
      } catch {
        alert("Error cargando artículo");
      }
    }

    document.getElementById("updateForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const articulo = {
        nombre: document.getElementById("nombre").value,
        descripcion: document.getElementById("descripcion").value,
        marca: document.getElementById("marca").value,
        valor: document.getElementById("valor").value,
        valor_conseguido: document.getElementById("valor_conseguido").value,
        stock: document.getElementById("stock").value,
        fecha_vencimiento: document.getElementById("fecha_vencimiento").value,
        proveedor: document.getElementById("proveedor").value
      };

      try {
        const response = await fetch(`http://localhost/problema/inventario-soa/elapi/api.php?accion=articulos&id=${id}`, {
          method: "PUT",
          headers: {
            "Content-Type": "application/json",
            "Authorization": "Bearer " + token
          },
          body: JSON.stringify(articulo)
        });
        const data = await response.json();
        if (response.ok) {
          alert("Artículo actualizado correctamente");
          window.location.href = "select.php";
        } else {
          alert(data.Error || "Error al actualizar");
        }
      } catch {
        alert("Error de conexión con la API");
      }
    });

    cargarArticulo();
  </script>
</body>
</html>
