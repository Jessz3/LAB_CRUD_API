<?PHP
require_once "Modelo/conexion.php";
require_once "Modelo/ValidarForm.php";
require_once "Modelo/Productos.php";

Class ProductoController{

	private $db;
	private $misDatos;
	Private $myProducto;

	public function __construct(){

		$this->db = new mod_db();

		$this->misDatos = new FormValidator();

		$this->myProducto = new ObjProductos($this->db);
	}

	//CREAR PRODUCTO
	public function crearProducto($data)
	{
		$this->misDatos->enviarDatos($data);

		$this->misDatos->setRequiredFields([
			'codigo',
			'producto',
			'precio',
			'cantidad'
		]);

		$this->misDatos->validate();

		if ($this->misDatos->getError()) {

			http_response_code(400);

			echo json_encode([
				"success" => false,
				"message" => "Los datos contienen errores",
				"errors" => $this->misDatos->getErrorArray()
			]);

			return;
		}

		$this->myProducto->DatosRequeridos($data);

		if ($this->myProducto->guardar()) {

			http_response_code(201);

			echo json_encode([
				"success" => true,
				"message" => "Producto creado exitosamente",
				"errors" => []
			]);

		} else {

			http_response_code(500);

			echo json_encode([
				"success" => false,
				"message" => "No se pudo crear el producto",
				"errors" => []
			]);
		}
	
	}//fin de public function crearProducto


	//LISTAR PRODUCTOS
	public function listarProductos($buscar = ""){
		$resultados = $this->myProducto->listar($buscar);
		if (count($resultados) > 0) {

				$product_arr = [];
				$contador = 0;
				
				foreach ($resultados as $row){
					
					$contador = $contador + 1;
					$product_item = [
						"id"       => $row["id"],       
						"producto" => $row["producto"],
						"precio"   => $row["precio"],
						"cantidad" => $row["cantidad"],
						"codigo"   => $row["codigo"]

					];
					array_push($product_arr,$product_item);
					}
						
						http_response_code(200);
						echo json_encode([
								"success" => true,
								"message" => "Productos encontrados",
								"errors" => [],
								"total" => $contador,
								"data"  => $product_arr]);
					
		} else {
				http_response_code(200);
				echo json_encode([
					"success" => true,
					"message" => "No se encontraron productos",
					"errors" => [],
					"total" => 0,
					"data" => []
				]);
		}

	} //fin del método ListarProductos	

	//EDITAR PRODUCTO
	public function editarProducto($data)
	{
		$this->misDatos->enviarDatos($data);

		$this->misDatos->setRequiredFields([
			'id',
			'codigo',
			'producto',
			'precio',
			'cantidad'
		]);

		$this->misDatos->validate();

		if ($this->misDatos->getError()) {

			http_response_code(400);

			echo json_encode([
				"success" => false,
				"message" => "Los datos contienen errores",
				"errors" => $this->misDatos->getErrorArray()
			]);

			return;
		}

		$this->myProducto->DatosRequeridos($data);

		if ($this->myProducto->editar()) {

			http_response_code(200);

			echo json_encode([
				"success" => true,
				"message" => "Producto actualizado correctamente",
				"errors" => []
			]);

		} else {

			http_response_code(500);

			echo json_encode([
				"success" => false,
				"message" => "No se pudo actualizar el producto",
				"errors" => []
			]);
		}
	}

	//BUSCAR PRODUCTO POR ID
	public function buscarProducto($id)
	{
		$resultado = $this->myProducto->buscar($id);

		if(count($resultado) > 0)
		{
			http_response_code(200);

			echo json_encode([
				"success" => true,
				"message" => "Producto encontrado",
				"errors" => [],
				"data" => $resultado[0]
			]);

		} else {

			http_response_code(404);

			echo json_encode([
				"success" => false,
				"message" => "Producto no encontrado",
				"errors" => []
			]);
		}
	}

	//ELIMINAR PRODUCTO
	public function eliminarProducto($id)
	{
		if($this->myProducto->eliminar($id))
		{
			echo json_encode([
				"success" => true,
				"message" => "Producto eliminado",
				"errors" => []
			]);
		}
		else
		{
			echo json_encode([
				"success" => false,
				"message" => "No se pudo eliminar",
				"errors" => []
			]);
		}
	}

} 

?>