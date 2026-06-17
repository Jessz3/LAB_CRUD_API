<?PHP
class FormValidator {
    private $data;
    private $requiredFields = [];
    private $arrayErrores = [];

    private $banderaError = false;


    public function enviarDatos($postData) {
        $this->data = $postData;
    }
    public function setRequiredFields(array $fields) {
    $this->requiredFields = $fields;
    }
    public function validate() {
        // Common validation rules
        $this->validateRequiredFields();
        $this->validateNumerics(['precio', 'cantidad']); 
    }

    private function validateRequiredFields(){
        foreach ($this->requiredFields as $field) {
            
            if (!isset($this->data[$field]) || is_null($this->data[$field]) || $this->data[$field] === "" || $this->data[$field]=== 0) {
                $this->arrayErrores[$field] = "{$field} is required.";
                $this->banderaError = true;
            }
        }
    }

    private function validateNumerics(array $fields){
    foreach ($fields as $field) {
        // Verifica si el campo existe y NO es numérico O es negativo
        if (isset($this->data[$field]) && (!is_numeric($this->data[$field]) || $this->data[$field] < 0)) {
            $this->arrayErrores[$field] = "{$field} debe ser un valor numérico positivo.";
            $this->banderaError = true;
        }
    }
}

    public function getError():bool {

        return $this->banderaError;
    }

    public function getErrorArray(): array {
    return $this->arrayErrores;
    }

}


?>