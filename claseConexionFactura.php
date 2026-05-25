<?php
class claseConexionFactura {
    private $host = "localhost";
    private $usuario = "root";
    private $password = "1234";
    private $bd = "Don_Porky";
    private $puerto = 3306;
    private $conexion;

    public function __construct() {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd, $this->puerto);
        if ($this->conexion->connect_error) die("Error: " . $this->conexion->connect_error);
    }

    public function obtenerFacturas() {
        return $this->conexion->query("SELECT f.*, o.idOrden as nOrden FROM Factura f INNER JOIN Orden o ON f.idOrden = o.idOrden");
    }

    public function insertar($numFactu, $fecha, $subtotal, $total, $idOrden) {
        $sql = "INSERT INTO Factura (numFactu, fecha, subtotal, total, idOrden) VALUES ('$numFactu', '$fecha', $subtotal, $total, $idOrden)";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM Factura WHERE idFactura=$id");
    }

    public function seleccionarFactura($id) {
        return $this->conexion->query("SELECT * FROM Factura WHERE idFactura=$id");
    }

    public function modificar($id, $numFactu, $fecha, $subtotal, $total, $idOrden) {
        $sql = "UPDATE Factura SET numFactu='$numFactu', fecha='$fecha', subtotal=$subtotal, total=$total, idOrden=$idOrden WHERE idFactura=$id";
        return $this->conexion->query($sql);
    }

    public function obtenerOrdenes() {
        return $this->conexion->query("SELECT * FROM Orden");
    }
}
?>
