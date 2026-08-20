<?php

require_once 'datosproductos.php';

$mensaje = "";

$productos = datosProductos::listarProductos();

if (isset($_POST["guardar"]) && $_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nom_producto"]);
    $costo = (float)$_POST["costo"];
    $porcentaje = (int)$_POST["porc_venta"];
    $precio = (float)$_POST["precio_venta"];
    $imagen = trim($_POST["imagen"]);
    $fecha = $_POST["fecha"];

    $producto = new datosProductos(
        null,
        $nombre,
        $costo,
        $porcentaje,
        $precio,
        $imagen,
        0,
        $fecha
    );

    $producto->guardarProducto();

    $mensaje = "Producto guardado correctamente.";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventario - Ediciones Fares</title>

    <link rel="stylesheet"
    href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet"
    href="css/style.css">

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f4f5f6;
        }

        .contenedor-fares {
            width: 85%;
            margin: 30px auto;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .encabezado-fares {
            background-color: #4a4a4a;
            color: white;
            padding: 25px;
        }

        .encabezado-fares h1 {
            margin: 0;
            font-size: 32px;
            font-weight: normal;
        }

        .menu-fares {
            background-color: #ffffff;
            border-bottom: 1px solid #ddd;
            padding: 10px 25px;
        }

        .menu-fares a {
            display: inline-block;
            padding: 10px 18px;
            margin-right: 10px;
            color: #333;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
        }

        .menu-fares a:hover {
            background-color: #e9ecef;
        }

        .menu-fares .activo {
            background-color: #6c757d;
            color: white;
        }

        .contenido-inventario {
            padding: 15px;
        }

        .tarjeta-inventario {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            background-color: white;
        }

        .titulo-tarjeta {
            background-color: #6c757d;
            color: white;
            padding: 15px;
        }

        .titulo-tarjeta h4 {
            margin: 0;
            font-weight: bold;
        }

        .cuerpo-tarjeta {
            padding: 12px;
        }

        .btn-fares {
            background-color: #6c757d;
            color: white;
            border: none;
        }

        .btn-fares:hover {
            background-color: #5a6268;
            color: white;
        }

        .pie-fares {
            text-align: center;
            padding: 25px;
            color: #8a9aaa;
        }

        /* ===== TABLA DE INVENTARIO ===== */

.tarjeta-inventario .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.tarjeta-inventario table {
    width: 100%;
    margin-bottom: 0;
    font-size: 14px;
}

.tarjeta-inventario table th,
.tarjeta-inventario table td {
    padding: 10px 12px;
    vertical-align: middle;
    white-space: nowrap;
}

.tarjeta-inventario table th {
    font-weight: 600;
}

.tarjeta-inventario .titulo-tarjeta {
    padding: 12px 15px;
}

.tarjeta-inventario .titulo-tarjeta h4 {
    margin: 0;
    font-size: 20px;
}
    </style>
</head>

<body>

<div class="contenedor-fares">

    <!-- ENCABEZADO -->
    <div class="encabezado-fares">
        <h1>Ediciones Fares</h1>
    </div>

    <!-- MENÚ -->
    <div class="menu-fares">

        <a href="index.php">Principal</a>

        <a href="#">Libros</a>

        <a href="productos.php" class="activo">
            Inventario
        </a>

        <a href="#">Contacto</a>

    </div>

    <!-- CONTENIDO -->
    <div class="contenido-inventario">

        <div class="row">

            <!-- FORMULARIO -->
            <div class="col-md-5 mb-4">

                <div class="tarjeta-inventario">

                    <div class="titulo-tarjeta">
                        <h4>Ingresar producto</h4>
                    </div>

                    <div class="cuerpo-tarjeta">

                        <?php if ($mensaje != "") { ?>

                            <div class="alert alert-success">
                                <?php echo $mensaje; ?>
                            </div>

                        <?php } ?>

                        <form method="post">

                            <div class="form-group">
                                <label>Nombre del producto:</label>

                                <input
                                    type="text"
                                    name="nom_producto"
                                    class="form-control"
                                    placeholder="Nombre del producto"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Costo:</label>

                                <input
                                    type="number"
                                    name="costo"
                                    class="form-control"
                                    step="0.01"
                                    min="0"
                                    placeholder="0.00"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Porcentaje de venta:</label>

                                <input
                                    type="number"
                                    name="porc_venta"
                                    class="form-control"
                                    min="0"
                                    placeholder="20"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Precio de venta:</label>

                                <input
                                    type="number"
                                    name="precio_venta"
                                    class="form-control"
                                    step="0.01"
                                    min="0"
                                    placeholder="0.00"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Imagen:</label>

                                <input
                                    type="text"
                                    name="imagen"
                                    class="form-control"
                                    placeholder="100.jpg">
                            </div>

                            <div class="form-group">
                                <label>Fecha:</label>

                                <input
                                    type="date"
                                    name="fecha"
                                    class="form-control"
                                    required>
                            </div>

                            <button
    type="submit"
    name="guardar"
    class="btn btn-fares">

    <i class="fa-solid fa-floppy-disk"></i>
    Guardar producto

</button>

                            <a
                                href="frmMovimiento.php"
                            class="btn btn-secondary">

                                Cargar inventario

                            </a>

                        </form>

                    </div>

                </div>

            </div>

            <!-- ESPACIO PARA PRODUCTOS -->
            <div class="col-md-7 mb-4">

                <div class="tarjeta-inventario">

                    <div class="titulo-tarjeta text-center">
                        <h4>Productos registrados</h4>
                    </div>

                    <div class="cuerpo-tarjeta p-0">

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead class="thead-light">

                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Costo</th>
                    <th>% Venta</th>
                    <th>Precio venta</th>
                    <th>Stock</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($productos)) { ?>

                    <?php foreach ($productos as $producto) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($producto->codigo); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($producto->nom_producto); ?>
                            </td>

                            <td>
                                <?php echo number_format($producto->costo, 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($producto->porc_venta); ?>%
                            </td>

                            <td>
                                <?php echo number_format($producto->precio_venta, 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($producto->stock); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($producto->Fecha); ?>
                            </td>

                            <td class="acciones">

    <a
        href="frmeditarproducto.php?id=<?php echo $producto->codigo; ?>"
        class="btn btn-warning btn-sm">

        <i class="fa-solid fa-pen"></i>

    </a>

    <a
        href="eliminarproducto.php?id=<?php echo $producto->codigo; ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('¿Desea eliminar este producto?');">

        <i class="fa-solid fa-trash"></i>

    </a>

</td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="7" class="text-center text-muted">
                            No hay productos registrados.
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

                </div>

            </div>

        </div>

    </div>

    <!-- PIE -->
    <div class="pie-fares">
        Ediciones Fares
    </div>

</div>

</body>
</html>