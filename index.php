<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Productos</title>

    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container mt-4">

    <div class="row">

        <!-- FORMULARIO -->
        <div class="col-lg-4">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="text-center mb-0">
                        Registro de Productos
                    </h4>
                </div>

                <div class="card-body">

                    <form id="frmProducto">

                        <input
                            type="hidden"
                            id="id"
                            name="id">

                        <div class="form-group">

                            <label>Código</label>

                            <input
                                type="text"
                                id="codigo"
                                name="codigo"
                                class="form-control"
                                placeholder="Código">

                        </div>

                        <div class="form-group">

                            <label>Producto</label>

                            <input
                                type="text"
                                id="producto"
                                name="producto"
                                class="form-control"
                                placeholder="Nombre del producto">

                        </div>

                        <div class="form-group">

                            <label>Precio</label>

                            <input
                                type="number"
                                step="0.01"
                                id="precio"
                                name="precio"
                                class="form-control"
                                placeholder="Precio">

                        </div>

                        <div class="form-group">

                            <label>Cantidad</label>

                            <input
                                type="number"
                                id="cantidad"
                                name="cantidad"
                                class="form-control"
                                placeholder="Cantidad">

                        </div>

                        <div class="form-group">

                            <button
                                type="button"
                                id="btnGuardar"
                                class="btn btn-primary btn-block">

                                Guardar

                            </button>

                        </div>

                        <div class="form-group">

                            <button
                                type="button"
                                id="btnLimpiar"
                                class="btn btn-secondary btn-block">

                                Limpiar

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <!-- TABLA -->
        <div class="col-lg-8">

            <div class="row">

                <div class="col-lg-6 ml-auto">

                    <div class="form-group">

                        <label>Buscar</label>

                        <input
                            type="text"
                            id="buscar"
                            class="form-control"
                            placeholder="Buscar producto">

                    </div>

                </div>

            </div>

            <div class="card shadow">

                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Listado de Productos</h4>
                </div>

                <div class="card-body">

                    <table class="table table-bordered table-hover">

                        <thead class="thead-dark">

                            <tr>
                                <th>ID</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Acciones</th>
                            </tr>

                        </thead>

                        <tbody id="tblProductos">

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="js/script.js"></script>

</body>

</html>