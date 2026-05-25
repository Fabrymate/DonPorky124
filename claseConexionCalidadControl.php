<?php
class claseConexionCalidadControl {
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

    public function obtenerRevisiones() {
        return $this->conexion->query("SELECT c.*, o.idOrden as nOrden FROM CalidadControl c INNER JOIN Orden o ON c.idOrden = o.idOrden");
    }

    public function insertar($fechaRevision, $estadoHigiene, $idOrden) {
        $sql = "INSERT INTO CalidadControl (fechaRevision, estadoHigiene, idOrden) VALUES ('$fechaRevision', '$estadoHigiene', $idOrden)";
        return $this->conexion->query($sql);
    }

    public function eliminar($id) {
        return $this->conexion->query("DELETE FROM CalidadControl WHERE idRevision=$id");
    }

    public function seleccionarRevision($id) {
        return $this->conexion->query("SELECT * FROM CalidadControl WHERE idRevision=$id");
    }

    public function modificar($id, $fechaRevision, $estadoHigiene, $idOrden) {
        $sql = "UPDATE CalidadControl SET fechaRevision='$fechaRevision', estadoHigiene='$estadoHigiene', idOrden=$idOrden WHERE idRevision=$id";
        return $this->conexion->query($sql);
    }

    public function obtenerOrdenes() {
        return $this->conexion->query("SELECT * FROM Orden");
    }
}
?>
