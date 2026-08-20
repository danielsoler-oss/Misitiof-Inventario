<?php

require_once 'classMovimiento.php';
require_once 'datosproductos.php';

// Declarar variables
$cod_pro = "";
$vfeccha = "";
$vcantidad_movi = "";

// Función para limpiar los datos
function filtrofares($dat_fares)
{
    $datos = trim($dat_fares);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);

    return $datos;
}

// Comprobar que los datos vienen por POST
if (isset($_POST["guardar"]) && $_SERVER["REQUEST_METHOD"] == "POST") {

    // Código del producto
    if (!empty($_POST["codpro"])) {
        $cod_pro = filtrofares($_POST["codpro"]);
    }

    // Fecha del movimiento
    if (!empty($_POST["fechamovi"])) {
        $vfeccha = filtrofares($_POST["fechamovi"]);
    }

    // Cantidad
    if (!empty($_POST["cantpro"])) {
        $vcantidad_movi = filtrofares($_POST["cantpro"]);
    }

    // Obtener el stock actual
    $stockAct = 0;

    $productoSelect = datosProductos::consultarProductoCod($cod_pro);

    foreach ($productoSelect as $producto1) {
        $stockAct = (int)$producto1->stock;
    }

    // Crear objeto movimiento
    $datosmov = new datos_Movimiento(
        null,
        $cod_pro,
        $vfeccha,
        $vcantidad_movi
    );

    // Guardar movimiento y actualizar stock
    $datosmov->guardarmov($stockAct);
}

// Regresar al formulario
header('Location: frmMovimiento.php');
die();

?>