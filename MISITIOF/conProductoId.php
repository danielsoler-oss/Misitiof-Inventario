<?php

require_once 'datosproductos.php';

$cod_pro = isset($_GET['dato']) ? intval($_GET['dato']) : 0;

$nom_pro = "Producto no seleccionado";

if ($cod_pro > 0) {

    $productoSelect =
        datosProductos::consultarProductoCod($cod_pro);

    foreach ($productoSelect as $producto1) {

        $nom_pro = $producto1->get_nom_producto();
    }
}

echo $nom_pro;

?>