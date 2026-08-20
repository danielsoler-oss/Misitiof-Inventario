<?php

require_once 'datosproductos.php';

if (!isset($_GET['id'])) {
    header("Location: productos.php");
    exit;
}

$codigo = $_GET['id'];

$registros = datosProductos::consultarProductoCod($codigo);

if (empty($registros)) {
    header("Location: productos.php");
    exit;
}

$producto = $registros[0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nom_producto']);
    $costo = (float) $_POST['costo'];
    $porcentaje = (int) $_POST['porc_venta'];
    $precio = (float) $_POST['precio_venta'];
    $imagen = trim($_POST['imagen']);
    $stock = (int) $_POST['stock'];
    $fecha = $_POST['fecha'];

    $productoEditar = new datosProductos(
        $codigo,
        $nombre,
        $costo,
        $porcentaje,
        $precio,
        $imagen,
        $stock,
        $fecha
    );

    $productoEditar->actualizarProducto();

    header("Location: productos.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar producto - Ediciones Fares</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="css/style.css">
</head>

<body>

    <div class="container mt-4">

        <div class="card">

            <div class="card-header">
                <h4>Modificar producto</h4>
            </div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Código:</label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_codproducto()); ?>"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del producto:</label>

                        <input
                            type="text"
                            name="nom_producto"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_nom_producto()); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Costo:</label>

                        <input
                            type="number"
                            step="0.01"
                            name="costo"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_costoproducto()); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Porcentaje de venta:</label>

                        <input
                            type="number"
                            name="porc_venta"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_porc_ventapro()); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Precio de venta:</label>

                        <input
                            type="number"
                            step="0.01"
                            name="precio_venta"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_precio_ventapro()); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Imagen:</label>

                        <input
                            type="text"
                            name="imagen"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_imagenpro()); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock:</label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_stockpro()); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha:</label>

                        <input
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="<?php echo htmlspecialchars($producto->get_fechapro()); ?>"
                            required>
                    </div>

                    <button type="submit" class="btn btn-secondary">
                        Guardar cambios
                    </button>

                    <a href="productos.php" class="btn btn-light">
                        Cancelar
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>