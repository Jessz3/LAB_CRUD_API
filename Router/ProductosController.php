<?PHP
require_once "Modelo/conexion.php";
require_once "Modelo/ValidarForm.php";
require_once "Modelo/Productos.php";

Class ProductoController{

	private $db;
	private $conn;
	private $codigo;
	private $producto;
	private $precio;
	private $cantidad;

	private $misDatos;

	Private $myProducto;

	public function __construct(){

		$this->db = new mod_db();
		$this->conn = $this->db->getConexion();

		$this->misDatos = new FormValidator();

		$this->myProducto = new ObjProductos($this->db);

	}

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


		public function listarProductos(){
			$resultados = $this->myProducto->listar();
			if (count($resultados) > 0) {
				//echo "Se encontraron " . count($resultados) . " registros.";

					$product_arr = [];
					$contador = 0;
					//si usas fetchAll(PDO::FETCH_ASSOC)
					
					foreach ($resultados as $row){
						
						$contador = $contador + 1;
						$product_item = [
							"id"       => $row["id"],       // <-- 
							"producto" => $row["producto"],
							"precio"   => $row["precio"],
							"cantidad" => $row["cantidad"],
							"codigo"   => $row["codigo"]

						];
						array_push($product_arr,$product_item);
						}//fin del doreach;
							
							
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


} //fin de la clase

?>