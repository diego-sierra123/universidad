<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Artículos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script type="text/javascript">
        function detener() {
            window.history.forward();
        }
        setTimeout("detener()", 0);
    </script>
</head>

</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Lista de Artículos</h2>
      <div>
        <input type="text" id="buscar" class="form-control d-inline-block w-auto" placeholder="Buscar por nombre...">
        <a href="../salir.php" class="btn btn-secondary ms-2">Salir</a>
        <a href="insert.php" id="btnInsertar" class="btn btn-success ms-2 d-none">Insertar</a>
      </div>
    </div>

    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Marca</th>
          <th>Valor</th>
          <th>Valor Conseguido</th>
          <th>Stock</th>
          <th>Fecha Vencimiento</th>
          <th>Foto</th>
          <th>Proveedor</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="articulosBody">
        <tr><td colspan="11" class="text-center">Cargando artículos...</td></tr>
      </tbody>
    </table>
  </div>

  <script>
    const token = localStorage.getItem("token");
    const rol = localStorage.getItem("rol");
    let articulosGlobal = []; // Guardamos todos los artículos aquí

    if (!token) {
      alert("Debe iniciar sesión primero");
      window.location.href = "../login/login.php";
    }

    if (rol === "admin") {
      document.getElementById("btnInsertar").classList.remove("d-none");
    }

    async function eliminarArticulo(id) {
      if (!confirm("¿Seguro que deseas eliminar este artículo?")) return;
      try {
        const response = await fetch(`http://localhost/problema/inventario-soa/elapi/api.php?accion=articulos&id=${id}`, {
          method: "DELETE",
          headers: { "Authorization": "Bearer " + token }
        });

        const data = await response.json();
        if (response.ok) {
          alert("Artículo eliminado correctamente");
          cargarArticulos();
        } else {
          alert(data.Error || "Error al eliminar");
        }
      } catch {
        alert("Error de conexión con la API");
      }
    }

    function renderArticulos(lista) {
      const tbody = document.getElementById("articulosBody");
      tbody.innerHTML = "";

      if (lista.length === 0) {
        tbody.innerHTML = `<tr><td colspan="11" class="text-center">No se encontraron artículos</td></tr>`;
        return;
      }
      

      lista.forEach((art, i) => {
        tbody.innerHTML += `
          <tr>
            <td>${i + 1}</td>
            <td>${art.nombre}</td>
            <td>${art.descripcion}</td>
            <td>${art.marca}</td>
            <td>$${parseFloat(art.valor).toLocaleString()}</td>
            <td>$${parseFloat(art.valor_conseguido).toLocaleString()}</td>
            <td>${art.stock}</td>
            <td>${art.fecha_vencimiento}</td>
            <td>${art.foto ? `<img src="${art.foto}" style="max-width:80px">` : "Sin imagen"}</td>
            <td>${art.proveedor}</td>
            <td class="text-center">
            ${rol === "admin" ? `
                <div class="d-flex justify-content-center gap-2">
                <a href="update.php?id=${art.id_articulo}" class="btn btn-warning btn-sm">Actualizar</a>
                <button class="btn btn-danger btn-sm" onclick="eliminarArticulo(${art.id_articulo})">Eliminar</button>
                </div>
            ` : "—"}
            </td>

          </tr>
        `;
      });
    }

    async function cargarArticulos() {
      try {
        const url = "http://localhost/problema/inventario-soa/elapi/api.php?accion=articulos";
        const response = await fetch(url, {
          headers: { "Authorization": "Bearer " + token }
        });
        const data = await response.json();

        if (response.ok && Array.isArray(data)) {
          articulosGlobal = data; // Guardamos todos los artículos
          renderArticulos(articulosGlobal);
        } else {
          document.getElementById("articulosBody").innerHTML =
            `<tr><td colspan="11" class="text-center">No hay artículos</td></tr>`;
        }
      } catch {
        document.getElementById("articulosBody").innerHTML =
          `<tr><td colspan="11" class="text-center text-danger">Error de conexión con la API</td></tr>`;
      }
    }

    // Filtrado en tiempo real
    document.getElementById("buscar").addEventListener("keyup", (e) => {
      const texto = e.target.value.toLowerCase();
      const filtrados = articulosGlobal.filter(art =>
        art.nombre.toLowerCase().includes(texto)
      );
      renderArticulos(filtrados);
    });

    cargarArticulos();
  </script>
</body>
</html>
