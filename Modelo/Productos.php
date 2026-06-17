<?php

require_once "Modelo/SanitizarEntrada.php";

class ObjProductos
{
    private $Codigo;
    private $Producto;
    private $Precio;
    private $Cantidad;
    private $idp;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Método para asignar los datos requeridos
    public function DatosRequeridos(array $datos)
    {
        if (isset($datos["id"])) {
            $this->idp = $datos["id"];
        }

        $this->Codigo = SanitizarEntrada::limpiarXSS($datos["codigo"]);

        $datos["producto"] = SanitizarEntrada::limpiarXSS($datos["producto"]);
        $this->Producto = SanitizarEntrada::TipoTitulo($datos["producto"]);

        $this->Precio = $datos["precio"];
        $this->Cantidad = $datos["cantidad"];
    }

    // Getters
    public function getCodigo()
    {
        return $this->Codigo;
    }

    public function getProducto()
    {
        return $this->Producto;
    }

    public function getPrecio()
    {
        return $this->Precio;
    }

    public function getCantidad()
    {
        return $this->Cantidad;
    }

    public function getId()
    {
        return $this->idp;
    }

    // GUARDAR
    public function guardar()
    {
        $data = [
            "codigo" => $this->Codigo,
            "producto" => $this->Producto,
            "precio" => $this->Precio,
            "cantidad" => $this->Cantidad
        ];

        return $this->pdo->insertSeguro("productos", $data);
    }

    // EDITAR
    public function editar()
    {
        $dataActualizar = [
            "codigo" => $this->Codigo,
            "producto" => $this->Producto,
            "precio" => $this->Precio,
            "cantidad" => $this->Cantidad
        ];

        $condicion = [
            "id" => $this->idp
        ];

        return $this->pdo->updateSeguro(
            "productos",
            $dataActualizar,
            $condicion
        );
    }

    // LISTAR
    public function listar($buscar = "")
    {
        if($buscar != "")
        {
            $buscar = "%$buscar%";

            $sql = "
                SELECT *
                FROM productos
                WHERE codigo LIKE :buscar
                OR producto LIKE :buscar
                OR precio LIKE :buscar
                OR cantidad LIKE :buscar
                ORDER BY id DESC
            ";

            $stmt = $this->pdo->getConexion()->prepare($sql);

            $stmt->bindValue(":buscar", $buscar);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $this->pdo->Arreglos(
            "SELECT * FROM productos ORDER BY id DESC"
        );
    }

    // BUSCAR POR ID
    public function buscar($id)
    {
        $id = (int)$id;

        $resultado = $this->pdo->Arreglos(
            "SELECT * FROM productos WHERE id = $id"
        );

        return $resultado;
    }

    // ELIMINAR
    public function eliminar($id)
    {
        $condicion = [
            "id" => $id
        ];

        return $this->pdo->deleteSeguro(
            "productos",
            $condicion
        );
    }
}