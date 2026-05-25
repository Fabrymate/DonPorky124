<?php
class claseConexionOrden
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

    public function obtenerOrdenes()
    {
        // Join para mostrar nombres en lugar de solo IDs
        $sql = "SELECT o.*, c.nombre as cliente, e.nombre as empleado, m.numMesa 
                FROM Orden o 
                LEFT JOIN Cliente c ON o.idCliente = c.idCliente
                LEFT JOIN Empleado e ON o.idEmpleado = e.idEmpleado
                LEFT JOIN Mesa m ON o.idMesa = m.idMesa";
        return $this->conexion->query($sql);
    }

    public function insertar($fecha, $total, $estado, $idCliente, $idEmpleado, $idMesa)
    {
        $sentencia = "INSERT INTO Orden (fecha, total, estado, idCliente, idEmpleado, idMesa) 
                      VALUES ('$fecha', $total, '$estado', $idCliente, $idEmpleado, $idMesa)";
        return $this->conexion->query($sentencia);
    }

    public function eliminar($id)
    {
        return $this->conexion->query("DELETE FROM Orden WHERE idOrden=$id");
    }

    public function seleccionarOrden($id)
    {
        return $this->conexion->query("SELECT * FROM Orden WHERE idOrden=$id");
    }

    public function modificar($id, $fecha, $total, $estado, $idCliente, $idEmpleado, $idMesa)
    {
        $sentencia = "UPDATE Orden SET fecha='$fecha', total=$total, estado='$estado', 
                      idCliente=$idCliente, idEmpleado=$idEmpleado, idMesa=$idMesa 
                      WHERE idOrden=$id";
        return $this->conexion->query($sentencia);
    }

    // Métodos auxiliares para llenar los Selects del formulario
    public function obtenerListado($tabla) {
        return $this->conexion->query("SELECT * FROM $tabla");
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>
