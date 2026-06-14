<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Productos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Registro de Productos</h3>
        </div>

        <div class="card-body">

            <form id="frmProducto">

                <input type="hidden" id="id" name="id">

                <div class="mb-3">
                    <label class="form-label">Código</label>
                    <input
                        type="text"
                        class="form-control"
                        id="codigo"
                        name="codigo">
                </div>

                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <input
                        type="text"
                        class="form-control"
                        id="producto"
                        name="producto">
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input
                        type="number"
                        step="0.01"
                        class="form-control"
                        id="precio"
                        name="precio"
                        min="0.01"
                        step="0.01">
                </div>

                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input
                        type="number"
                        class="form-control"
                        id="cantidad"
                        name="cantidad"
                        min="0"
                        step="1">
                </div>

                <button
                    type="button"
                    id="btnGuardar"
                    class="btn btn-success">
                    Guardar
                </button>

                <button
                    type="button"
                    id="btnLimpiar"
                    class="btn btn-secondary">
                    Limpiar
                </button>

            </form>

        </div>

    </div>

    <div class="card shadow mt-4">

        <div class="card-header bg-dark text-white">
            <h4>Listado de Productos</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody id="tblProductos">

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="js/script.js"></script>

</body>
</html>