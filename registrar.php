<?php

require_once "Router/ProductosController.php";

header("Content-Type: application/json; charset=UTF-8");

$controlador = new ProductoController();

$accion = $_POST["Accion"] ?? "";

switch ($accion)
{
    case "Guardar":

        $datos = [
            "codigo"   => $_POST["codigo"] ?? "",
            "producto" => $_POST["producto"] ?? "",
            "precio"   => $_POST["precio"] ?? "",
            "cantidad" => $_POST["cantidad"] ?? ""
        ];

        $controlador->crearProducto($datos);

    break;


    case "Modificar":

        $datos = [
            "id"       => $_POST["id"] ?? "",
            "codigo"   => $_POST["codigo"] ?? "",
            "producto" => $_POST["producto"] ?? "",
            "precio"   => $_POST["precio"] ?? "",
            "cantidad" => $_POST["cantidad"] ?? ""
        ];

        $controlador->editarProducto($datos);

    break;


    case "Buscar":

        $id = $_POST["id"] ?? 0;

        $controlador->buscarProducto($id);

    break;

    case "Eliminar":

    $id = $_POST["id"] ?? 0;

    $controlador->eliminarProducto($id);

    break;

    case "Listar":

    $buscar = $_POST["buscar"] ?? "";

    $controlador->listarProductos($buscar);

    break;


    default:

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Acción no válida",
            "errors" => []
        ]);

    break;

}