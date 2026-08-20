<?php

require_once 'conexionf2.php';

class datos_Movimiento
{
    private $idmovimiento;
    private $idproducto;
    private $fechamovimiento;
    private $cantidadmov;

    public function __construct(
        $idmovimiento = null,
        $idproducto = null,
        $fechamovimiento = null,
        $cantidadmov = 0
    ) {
        $this->idmovimiento = $idmovimiento;
        $this->idproducto = $idproducto;
        $this->fechamovimiento = $fechamovimiento;
        $this->cantidadmov = $cantidadmov;
    }

    // Getters

    public function get_idmovimiento()
    {
        return $this->idmovimiento;
    }

    public function get_idproducto()
    {
        return $this->idproducto;
    }

    public function get_fechamovimiento()
    {
        return $this->fechamovimiento;
    }

    public function get_cantidadmov()
    {
        return $this->cantidadmov;
    }

    // Setters

    public function set_idmovimiento($idmovimiento)
    {
        $this->idmovimiento = $idmovimiento;
    }

    public function set_idproducto($idproducto)
    {
        $this->idproducto = $idproducto;
    }

    public function set_fechamovimiento($fechamovimiento)
    {
        $this->fechamovimiento = $fechamovimiento;
    }

    public function set_cantidadmov($cantidadmov)
    {
        $this->cantidadmov = $cantidadmov;
    }

    // Guardar movimiento y actualizar stock

    public function guardarmov($stockActual)
    {
        $cantidadStock = (int)$this->cantidadmov;

        if (!isset($cantidadStock, $stockActual)) {
            exit;
        }

        $nuevo_stock = $stockActual + $cantidadStock;

        $conexion = new Conexion();

        try {

            $conexion->beginTransaction();

            // Guardar movimiento
            $consulta = $conexion->prepare(
                'INSERT INTO movimientos
                (id_producto, fecha, cantidad_movi)
                VALUES (:id_producto, :fecha, :cantidad)'
            );

            $consulta->bindParam(
                ':id_producto',
                $this->idproducto
            );

            $consulta->bindParam(
                ':fecha',
                $this->fechamovimiento
            );

            $consulta->bindParam(
                ':cantidad',
                $this->cantidadmov
            );

            $consulta->execute();

            // Actualizar stock
            $consultaStock = $conexion->prepare(
                'UPDATE inventario
                SET stock = :stock
                WHERE codigo = :codigo'
            );

            $consultaStock->bindParam(
                ':stock',
                $nuevo_stock
            );

            $consultaStock->bindParam(
                ':codigo',
                $this->idproducto
            );

            $consultaStock->execute();

            $conexion->commit();

        } catch (PDOException $e) {

            $conexion->rollBack();

            echo "Error al guardar los datos: " . $e->getMessage();
        }

        $conexion = null;
    }
}
?>