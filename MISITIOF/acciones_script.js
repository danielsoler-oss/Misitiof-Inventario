function mostrarProducto(producto) {

    if (producto.length === 0) {

        document.getElementById("nompro").value =
            "Producto no seleccionado";

        return;
    }

    var fnproducto = new XMLHttpRequest();

    fnproducto.onreadystatechange = function () {

        if (this.readyState === 4 && this.status === 200) {

            document.getElementById("nompro").value =
                this.responseText;
        }
    };

    fnproducto.open(
        "GET",
        "conProductoId.php?dato=" + producto,
        true
    );

    fnproducto.send();
}