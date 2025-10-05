<?php
require_once "./conexion.php";
require_once "ProxyApi.php";

$metodo = $_SERVER["REQUEST_METHOD"];
$accion = $_GET["accion"] ?? null;
$id = $_GET["id"] ?? null;

$proxy = new ProxyApi($cone);
$response = $proxy->handleRequest($accion, $metodo, $id);

echo json_encode($response);
