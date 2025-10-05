<?php
require_once "RealApi.php";

class ProxyApi {
    private $realApi;

    public function __construct($cone) {
        $this->realApi = new RealApi($cone);
    }

    private function verificarAuth() {
        $headers = getallheaders();
        if (!isset($headers["Authorization"])) {
            http_response_code(401);
            return ["Error" => "No autorizado, falta token"];
        }

        $token = str_replace("Bearer ", "", $headers["Authorization"]);
        if (empty($token)) {
            http_response_code(401);
            return ["Error" => "Token inválido"];
        }
        return true;
    }

    private function getJsonInput() {
    $input = file_get_contents("php://input");
    $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

    if (stripos($contentType, "application/json") !== false) {
        return json_decode($input, true) ?? [];
    }

    // Manejo de form-data con archivo
    $data = $_POST;
    if (!empty($_FILES)) {
        $data["_files"] = $_FILES; // adjuntamos los archivos para RealApi
    }
    return $data;
}


    public function handleRequest($accion, $metodo, $id) {
        switch ($accion) {
            case "login":
                if ($metodo === "POST") {
                    $data = $this->getJsonInput();

                    $gmail = $data["gmail"] ?? null;
                    $contrasena = $data["contrasena"] ?? null;
                    $rol = $data["rol"] ?? null;

                    if (!$gmail || !$contrasena || !$rol) {
                        http_response_code(400);
                        return ["Error" => "Faltan datos"];
                    }
                    return $this->realApi->login($gmail, $contrasena, $rol);
                }
                break;

            default:
                // Verificar token antes del CRUD
                $auth = $this->verificarAuth();
                if ($auth !== true) return $auth;

                switch ($metodo) {
                    case "GET":
                        return $this->realApi->getArticulos($id);

                    case "POST":
                        $data = $this->getJsonInput();
                        return $this->realApi->crearArticulo($data);

                    case "PUT":
                        if (!$id) {
                            http_response_code(400);
                            return ["Error" => "Falta el id"];
                        }

                        $data = $this->getJsonInput();
                        return $this->realApi->actualizarArticulo($id, $data);

                    case "DELETE":
                        if (!$id) {
                            http_response_code(400);
                            return ["Error" => "Falta el id"];
                        }
                        return $this->realApi->eliminarArticulo($id);

                    default:
                        http_response_code(405);
                        return ["Error" => "Método no permitido"];
                }
        }
    }
}
