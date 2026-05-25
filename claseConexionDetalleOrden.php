<?php
class claseConexionDetalleOrden
{
     private $host = "localhost";
    private $usuario = "root";
    private $password = "1234";
    private $bd = "Don_Porky";
    private $puerto = 3306;
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd, $this->puerto);
        if ($this->conexion->connect_error)
        {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }

    public function obtenerDetalles()
    {
        $sql = "SELECT d.*, p.nombre as platillo, o.idOrden as nOrden 
                FROM detalleOrden d
                INNER JOIN Platillo p ON d.idPlatillo = p.idPlatillo
                INNER JOIN Orden o ON d.idOrden = o.idOrden";
        return $this->conexion->query($sql);
    }

    public function insertar($cantidad, $precioUnitario, $idOrden, $idPlatillo)
    {
        $sentencia = "INSERT INTO detalleOrden (cantidad, precioUnitario, idOrden, idPlatillo) 
                      VALUES ($cantidad, $precioUnitario, $idOrden, $idPlatillo)";
        return $this->conexion->query($sentencia);
    }

    public function eliminar($id)
    {
        return $this->conexion->query("DELETE FROM detalleOrden WHERE idDetalle=$id");
    }

    public function seleccionarDetalle($id)
    {
        return $this->conexion->query("SELECT * FROM detalleOrden WHERE idDetalle=$id");
    }

    public function modificar($id, $cantidad, $precioUnitario, $idOrden, $idPlatillo)
    {
        $sentencia = "UPDATE detalleOrden SET cantidad=$cantidad, precioUnitario=$precioUnitario, 
                      idOrden=$idOrden, idPlatillo=$idPlatillo WHERE idDetalle=$id";
        return $this->conexion->query($sentencia);
    }

    public function obtenerListado($tabla) {
        return $this->conexion->query("SELECT * FROM $tabla");
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>
