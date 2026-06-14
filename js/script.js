document.addEventListener("DOMContentLoaded", () => {

    listarProductos();
    document
        .getElementById("btnGuardar")
        .addEventListener("click", guardarModificar);

    document
        .getElementById("btnLimpiar")
        .addEventListener("click", limpiarFormulario);
});


function guardarModificar()
{
    let accion = "Guardar";

    if(document.getElementById("id").value !== "")
    {
        accion = "Modificar";
    }
    enviarFormulario(accion);
}

function enviarFormulario(accion)
{
    const codigo = document.getElementById("codigo").value.trim();
    const producto = document.getElementById("producto").value.trim();
    const precio = document.getElementById("precio").value;
    const cantidad = document.getElementById("cantidad").value;
    const id = document.getElementById("id").value;
    const esEdicion = id !== "";

    if (
        codigo === "" ||
        producto === "" ||
        precio === "" ||
        cantidad === ""
    ) {
        Swal.fire({
            icon: "warning",
            title: "Campos requeridos",
            text: "Debe completar todos los campos."
        });
        return;
    }

    if (parseFloat(precio) <= 0) {
        Swal.fire({
            icon: "warning",
            title: "Precio inválido",
            text: "El precio debe ser mayor que cero."
        });
        return;
    }

    const cantidadNum = parseInt(cantidad);

    if (!esEdicion && cantidadNum < 1) {
        Swal.fire({
            icon: "warning",
            title: "Cantidad inválida",
            text: "Al crear un producto, la cantidad mínima es 1."
        });
        return;
    }

    if (esEdicion && cantidadNum < 0) {
        Swal.fire({
            icon: "warning",
            title: "Cantidad inválida",
            text: "La cantidad no puede ser negativa."
        });
        return;
    }

    let formData = new FormData();

    formData.append("Accion", accion);
    formData.append("id", id);
    formData.append("codigo", codigo);
    formData.append("producto", producto);
    formData.append("precio", precio);
    formData.append("cantidad", cantidad);

    fetch("registrar.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if (data.success) {
            Swal.fire({
                icon: "success",
                title: "Correcto",
                text: data.message
            });

            limpiarFormulario();
            listarProductos();
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error(error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Error de comunicación con el servidor"
        });
    });
}

function listarProductos()
{
    let formData = new FormData();

    formData.append("Accion", "Listar");
    fetch("registrar.php", {
        method: "POST",
        body: formData
    })

    .then(response => response.json())
    .then(data => {
        let tabla = document.getElementById("tblProductos");
        tabla.innerHTML = "";
        if(data.total === 0)
        {
            tabla.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        No hay productos registrados
                    </td>
                </tr>
            `;

            return;
        }

        data.data.forEach(producto => {
            tabla.innerHTML += `
                <tr>
                    <td>${producto.id}</td>
                    <td>${producto.codigo}</td>
                    <td>${producto.producto}</td>
                    <td>${producto.precio}</td>
                    <td>${producto.cantidad}</td>
                    <td>

                        <button
                            class="btn btn-warning btn-sm"
                            onclick="cargarProducto(${producto.id})">
                            Editar
                        </button>
                    </td>
                </tr>
            `;
        });

    })

    .catch(error => console.error(error));

}

function cargarProducto(id)
{
    let formData = new FormData();
    formData.append("Accion", "Buscar");
    formData.append("id", id);

    fetch("registrar.php", {
        method: "POST",
        body: formData

    })

    .then(response => response.json())

    .then(data => {
        if(data.success)
        {
            document.getElementById("id").value = data.data.id;
            document.getElementById("codigo").value = data.data.codigo;
            document.getElementById("producto").value = data.data.producto;
            document.getElementById("precio").value = data.data.precio;
            document.getElementById("cantidad").value = data.data.cantidad;
            document.getElementById("btnGuardar").textContent = "Actualizar";

        }
    })

    .catch(error => console.error(error));

}

function limpiarFormulario()
{
    document.getElementById("frmProducto").reset();
    document.getElementById("id").value = "";
    document.getElementById("btnGuardar").textContent = "Guardar";

}