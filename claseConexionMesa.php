<?php
class claseConexionMesa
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

    // Obtener todas las mesas
    public function obtenerMesas()
    {
        return $this->conexion->query("SELECT * FROM Mesa");
    }

    // Insertar una mesa
    public function insertar($numMesa, $estadoMesa)
    {
        $sentencia = "INSERT INTO Mesa (numMesa, estadoMesa) VALUES ($numMesa, '$estadoMesa')";
        return $this->conexion->query($sentencia);
    }

    // Eliminar una mesa
    public function eliminar($id)
    {
        return $this->conexion->query("DELETE FROM Mesa WHERE idMesa=$id");
    }

    // Seleccionar una mesa
    public function seleccionarMesa($id)
    {
        return $this->conexion->query("SELECT * FROM Mesa WHERE idMesa=$id");
    }

    // Modificar una mesa
    public function modificar($id, $numMesa, $estadoMesa)
    {
        $sentencia = "UPDATE Mesa SET numMesa=$numMesa, estadoMesa='$estadoMesa' WHERE idMesa=$id";
        return $this->conexion->query($sentencia);
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>
