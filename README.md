# CRUD de Productos

## Descripción

Aplicación web desarrollada en PHP, MySQL, JavaScript y Bootstrap que permite gestionar productos mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar).

La aplicación utiliza Programación Orientada a Objetos (POO), Fetch API para la comunicación asíncrona entre cliente y servidor, validaciones tanto del lado cliente como del servidor y respuestas en formato JSON.

---

# Tecnologías Utilizadas

## Frontend

* HTML5
* Bootstrap 4
* JavaScript
* SweetAlert2

## Backend

* PHP
* PDO (PHP Data Objects)
* Programación Orientada a Objetos (POO)

## Base de Datos

* MySQL

---

# Funcionalidades

* Registrar productos.
* Listar productos.
* Buscar productos en tiempo real.
* Modificar productos.
* Eliminar productos.
* Validar datos en cliente y servidor.
* Mostrar mensajes interactivos con SweetAlert2.

---

# Estructura del Proyecto

```text
Proyecto/
│
├── Modelo/
│   ├── conexion.php
│   ├── Productos.php
│   ├── SanitizarEntrada.php
│   └── ValidarForm.php
│
├── Router/
│   └── ProductosController.php
│
├── js/
│   └── script.js
│
├── registrar.php
└── index.php
```

---

# Arquitectura

El proyecto sigue una arquitectura organizada por capas:

## Modelo

Contiene las clases encargadas de acceder y manipular los datos.

### conexion.php

Gestiona la conexión a la base de datos utilizando PDO.

### Productos.php

Contiene la lógica relacionada con los productos:

* Guardar
* Listar
* Buscar
* Editar
* Eliminar

### SanitizarEntrada.php

Permite limpiar y sanitizar los datos recibidos para mejorar la seguridad.

### ValidarForm.php

Realiza validaciones del lado del servidor.

---

## Controlador

### ProductosController.php

Recibe las solicitudes, valida los datos y coordina la comunicación entre la vista y el modelo.

---

## Vista

### index.php

Contiene la interfaz gráfica desarrollada con Bootstrap.

### script.js

Gestiona la interacción del usuario mediante JavaScript y Fetch API.

Funciones principales:

* guardarModificar()
* enviarFormulario()
* listarProductos()
* cargarProducto()
* eliminarProducto()
* buscarProductos()
* limpiarFormulario()

---

# Base de Datos

Nombre de la base de datos:

```sql
productosdb
```

Tabla utilizada:

```sql
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50),
    producto VARCHAR(100),
    precio DECIMAL(10,2),
    cantidad INT
);
```

---

# Comunicación Cliente - Servidor

La comunicación se realiza mediante Fetch API utilizando peticiones POST.

Ejemplo:

```javascript
fetch("registrar.php", {
    method: "POST",
    body: formData
})
```

Las respuestas se reciben en formato JSON.

Ejemplo:

```json
{
    "success": true,
    "message": "Producto creado exitosamente",
    "errors": []
}
```

---

# Uso de Switch

## JavaScript

Se utiliza para determinar si la acción corresponde a guardar o modificar.

```javascript
function guardarModificar()
{
    let accion;

    switch(document.getElementById("id").value)
    {
        case "":
            accion = "Guardar";
        break;

        default:
            accion = "Modificar";
        break;
    }

    enviarFormulario(accion);
}
```

## PHP

Se utiliza para procesar las solicitudes enviadas desde el cliente.

```php
switch ($accion)
{
    case "Guardar":
        break;

    case "Modificar":
        break;

    case "Buscar":
        break;

    case "Eliminar":
        break;

    case "Listar":
        break;
}
```

---

# Validaciones Implementadas

## Cliente (JavaScript)

* Campos obligatorios.
* Precio mayor que cero.
* Cantidad válida.
* Mensajes mediante SweetAlert2.

## Servidor (PHP)

* Validación de campos requeridos.
* Validación de valores numéricos.
* Control de errores.
* Respuestas JSON.

---

# Seguridad

Se implementaron las siguientes medidas de seguridad:

* Uso de PDO.
* Consultas preparadas.
* Sanitización de entradas.
* Validaciones en cliente y servidor.
* Manejo de errores mediante respuestas JSON.

---

# Requisitos para Ejecutar

* PHP 8 o superior.
* MySQL.
* XAMPP o WAMP.
* Navegador web moderno.

---

# Autor

Este proyecto fue desarrollado por los estudiantes de la Universidad Tecnológica de Panamá:

Nombre: Erick Hou 8-1017-473 y Jessica Zheng 8-1033-370

Correo: erick.hou@utp.ac.pa y jessica.zheng@utp.ac.pa

Curso: Desarrollo de Software VII

Instructor del Laboratorio: Irina Fong

Fecha de ejecución: 17/06/2026
