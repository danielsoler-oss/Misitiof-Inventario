<?php

require_once 'datosproductos.php';

if (isset($_GET['id'])) {

    $codigo = $_GET['id'];

    $producto = new datosProductos($codigo);

    $producto->eliminarproducto();
}

header("Location: productos.php");
exit;

?>