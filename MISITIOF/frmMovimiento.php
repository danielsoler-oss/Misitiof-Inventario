<?php
require_once 'datosproductos.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inventario - Ediciones Fares</title>

    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-primary text-white">
            <h4>Cargar inventario</h4>
        </div>

        <div class="card-body">

            <form action="insertarMovimiento.php" method="post">

                <div class="form-group">
                    <label>Id del producto:</label>

                    <input
                        class="form-control"
                        type="text"
                        id="codpro"
                        name="codpro"
                        placeholder="Código del producto"
                        onkeyup="mostrarProducto(this.value)"
                        required>
                </div>

                <div class="form-group">
                    <label>Producto:</label>

                    <input
                        class="form-control"
                        type="text"
                        id="nompro"
                        name="nompro"
                        placeholder="Producto no seleccionado"
                        readonly>
                </div>

                <div class="form-group">
                    <label>Fecha:</label>

                    <input
                        class="form-control"
                        type="date"
                        name="fechamovi"
                        required>
                </div>

                <div class="form-group">
                    <label>Cantidad:</label>

                    <input
                        class="form-control"
                        type="number"
                        name="cantpro"
                        min="1"
                        placeholder="Cantidad de productos"
                        required>
                </div>

                <button
                    type="submit"
                    name="guardar"
                    class="btn btn-success">

                    Guardar

                </button>

                <a href="frmcliente.php"
                class="btn btn-secondary">

                    Regresar

                </a>

            </form>

        </div>

    </div>

</div>

<script src="acciones_script.js"></script>

</body>
</html>