<?php
require_once "./conexion.php";

class RealApi {
    private $cone;

    public function __construct($cone) {
        $this->cone = $cone;
    }

    // LOGIN
    public function login($gmail, $contrasena, $rol) {
    $consulta = "SELECT * FROM usuario WHERE gmail = ?";
    $stmt = $this->cone->prepare($consulta);
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if ($contrasena !== $usuario["contrasena"]) {
            return ["Error" => "Contraseña incorrecta"];
        }

        if ($rol !== $usuario["rol"]) {
            return ["Error" => "Rol incorrecto"];
        }

        // Login correcto para cualquier rol
        $token = base64_encode(random_bytes(32));
        return [
            "Mensaje" => "Login exitoso",
            "token" => $token,
            "rol" => $usuario["rol"]
        ];
        } else {
            return ["Error" => "Usuario no encontrado"];
        }
    }


    // CRUD
    public function getArticulos($id = null) {
    $baseUrl = "http://localhost/problema/inventario-soa/elapi/";

    if ($id) {
        $consulta = "SELECT * FROM articulos WHERE id_articulo = $id";
        $res = $this->cone->query($consulta);
        $fila = $res->fetch_assoc();
        if ($fila) {
            if (!empty($fila["foto"]) && strpos($fila["foto"], "http") !== 0) {
                $fila["foto"] = $baseUrl . $fila["foto"];
            }
            return $fila;
        } else {
            return ["Error" => "No se encontraron datos"];
        }
    } else {
        $consulta = "SELECT * FROM articulos";
        $res = $this->cone->query($consulta);
        $articulos = $res->fetch_all(MYSQLI_ASSOC);

        foreach ($articulos as &$fila) {
            if (!empty($fila["foto"]) && strpos($fila["foto"], "http") !== 0) {
                $fila["foto"] = $baseUrl . $fila["foto"];
            }
        }
        return $articulos;
    }
}


    public function crearArticulo($data) {
    $foto_url = null;

    // Verificar si hay un archivo
    if (isset($data["_files"]["foto"]) && $data["_files"]["foto"]["error"] === UPLOAD_ERR_OK) {
        $carpeta = __DIR__ . "/img/";
        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $nombreArchivo = time() . "_" . basename($data["_files"]["foto"]["name"]);
        $rutaDestino = $carpeta . $nombreArchivo;

        if (move_uploaded_file($data["_files"]["foto"]["tmp_name"], $rutaDestino)) {
            $foto_url = "img/" . $nombreArchivo; // ruta relativa
        }
    } else {
        // si viene por JSON o texto normal
        $foto_url = $data["foto"] ?? null;
    }

    $consulta = "INSERT INTO articulos 
        (nombre, descripcion, marca, valor, valor_conseguido, stock, fecha_vencimiento, foto, proveedor) 
        VALUES (
            '" . $this->cone->real_escape_string($data["nombre"]) . "',
            '" . $this->cone->real_escape_string($data["descripcion"]) . "',
            '" . $this->cone->real_escape_string($data["marca"]) . "',
            " . (is_numeric($data["valor"]) ? $data["valor"] : "NULL") . ",
            " . (is_numeric($data["valor_conseguido"]) ? $data["valor_conseguido"] : "NULL") . ",
            " . (is_numeric($data["stock"]) ? $data["stock"] : "NULL") . ",
            '" . $this->cone->real_escape_string($data["fecha_vencimiento"]) . "',
            '" . $this->cone->real_escape_string($foto_url) . "',
            '" . $this->cone->real_escape_string($data["proveedor"]) . "'
        )";

    if ($this->cone->query($consulta)) {
        return ["Mensaje" => "Artículo insertado", "foto" => $foto_url];
    }
    return ["Error" => "Ocurrió un error al insertar"];
}


    public function actualizarArticulo($id, $data) {
    $campos = [];

    if (isset($data["nombre"])) 
        $campos[] = "nombre='" . $this->cone->real_escape_string($data["nombre"]) . "'";
    if (isset($data["descripcion"])) 
        $campos[] = "descripcion='" . $this->cone->real_escape_string($data["descripcion"]) . "'";
    if (isset($data["marca"])) 
        $campos[] = "marca='" . $this->cone->real_escape_string($data["marca"]) . "'";
    if (isset($data["valor"])) 
        $campos[] = "valor=" . (is_numeric($data["valor"]) ? $data["valor"] : "NULL");
    if (isset($data["valor_conseguido"])) 
        $campos[] = "valor_conseguido=" . (is_numeric($data["valor_conseguido"]) ? $data["valor_conseguido"] : "NULL");
    if (isset($data["stock"])) 
        $campos[] = "stock=" . (is_numeric($data["stock"]) ? $data["stock"] : "NULL");
    if (isset($data["fecha_vencimiento"])) 
        $campos[] = "fecha_vencimiento='" . $this->cone->real_escape_string($data["fecha_vencimiento"]) . "'";

    // Manejo de la foto (igual que en crearArticulo)
    $foto_url = null;
    if (isset($data["_files"]["foto"]) && $data["_files"]["foto"]["error"] === UPLOAD_ERR_OK) {
        $carpeta = __DIR__ . "/img/";
        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $nombreArchivo = time() . "_" . basename($data["_files"]["foto"]["name"]);
        $rutaDestino = $carpeta . $nombreArchivo;

        if (move_uploaded_file($data["_files"]["foto"]["tmp_name"], $rutaDestino)) {
            $foto_url = "img/" . $nombreArchivo; // ruta relativa
        }
    } elseif (isset($data["foto"])) {
        // caso que venga como texto/JSON
        $foto_url = $data["foto"];
    }

    if ($foto_url !== null) {
        $campos[] = "foto='" . $this->cone->real_escape_string($foto_url) . "'";
    }

    if (isset($data["proveedor"])) 
        $campos[] = "proveedor='" . $this->cone->real_escape_string($data["proveedor"]) . "'";

    if (empty($campos)) {
        return ["Error" => "No se enviaron campos para actualizar"];
    }

    $consulta = "UPDATE articulos SET " . implode(", ", $campos) . " WHERE id_articulo=$id";

    if ($this->cone->query($consulta)) {
        return ["Mensaje" => "Artículo actualizado", "foto" => $foto_url];
    }
    return ["Error" => "Ocurrió un error al actualizar"];
}



    public function eliminarArticulo($id) {
        $consulta = "DELETE FROM articulos WHERE id_articulo = $id";
        if ($this->cone->query($consulta)) {
            return ["Mensaje" => "Articulo eliminado"];
        }
        return ["Error" => "Ocurrió un error al eliminar"];
    }
}
