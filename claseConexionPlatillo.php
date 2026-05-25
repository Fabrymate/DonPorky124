<?php
class claseConexionPlatillo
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
            die("Error de conexion: " . $this->conexion->connect_error);
        }
    }

    public function obtenerPlatillos()
    {
        return $this->conexion->query("SELECT * FROM Platillo");
    }
    

    /* Campos de la tabla:
       idPlatillo, nombre, salsas, precio, stock
       Para crear un registro necesitamos todos los datos excepto idPlatillo
    */
    public function insertar($nombre, $salsas, $precio, $stock)
    {
        $sentencia = "INSERT INTO Platillo (nombre, salsas, precio, stock)
        VALUES ('$nombre', '$salsas', $precio, $stock)";
        return $this->conexion->query($sentencia);
    }

    // Eliminar un platillo
    public function eliminar($id)
    {
        return $this->conexion->query("DELETE FROM Platillo WHERE idPlatillo=$id");
    }

    // Seleccionar un platillo
    public function seleccionarPlatillo($id)
    {
        return $this->conexion->query("SELECT * FROM Platillo WHERE idPlatillo=$id");
    }

    // Modificar un platillo
    public function modificar($id, $nombre, $salsas, $precio, $stock)
    {
        $sentencia = "UPDATE Platillo SET nombre='$nombre', salsas='$salsas', precio=$precio, stock=$stock
        WHERE idPlatillo=$id";
        return $this->conexion->query($sentencia);
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }

    public function buscarPlatillos($termino) {
    // Esto busca coincidencias en el nombre o en las salsas
    $sql = "SELECT * FROM Platillo WHERE nombre LIKE '%$termino%' OR salsas LIKE '%$termino%'";
    return $this->conexion->query($sql);
}

}
?>
