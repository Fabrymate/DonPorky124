<?php
class claseConexionCliente
{
     private $host = "localhost";
    private $usuario = "root";
    private $password = "1234";
    private $bd = "Don_Porky";
    private $puerto = 3306;
    private $conexion;
// para hacer un login, veras, verdad quese necesita hacer una tabla usuario, una nueva clase en visual y un nuevo implementa esa clase, la cosa es que quiero que el login como en la base de tiene que estar una tabla que diferencie a los 3(cliente, empleado y admin), pues necesito un login que el cliente pueda crear su cuenta, pero el empleado solo necesita ingresar su cuenta que le creo el admin, como si te das cuenta el admin puede crear desde la pagina cuentas de empleado, y como cada uno tiene diferentes accesos, admin tiene acceso a todas las tablas, empleado a casi todas menos a la de usuarios, clientes y empleado, y cliente solo tiene acceso a la tabal cliente y platillos, pero no hagas nada aun, te mandare 16 codigos(8 clases y 8 implemena de visual) y la base de datos para que hagas las modificaciones, entoces despues que recibas los 16 codigos y la base de datos puedes empezar 
    public function __construct()
    {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd, $this->puerto);

        if ($this->conexion->connect_error)
        {
            die("Error de conexion: " . $this->conexion->connect_error);
        }
    }

    public function obtenerClientes()
    {
        return $this->conexion->query("SELECT * FROM Cliente");
    }

    public function insertar($dui, $nombre, $direccion)
    {
        $sentencia = "INSERT INTO Cliente (dui, nombre, direccion) VALUES ('$dui', '$nombre', '$direccion')";
        return $this->conexion->query($sentencia);
    }

    public function eliminar($id)
    {
        return $this->conexion->query("DELETE FROM Cliente WHERE idCliente=$id");
    }

    public function seleccionarCliente($id)
    {
        return $this->conexion->query("SELECT * FROM Cliente WHERE idCliente=$id");
    }

    public function modificar($id, $dui, $nombre, $direccion)
    {
        $sentencia = "UPDATE Cliente SET dui='$dui', nombre='$nombre', direccion='$direccion' WHERE idCliente=$id";
        return $this->conexion->query($sentencia);
    }

    public function cerrarConexion()
    {
        $this->conexion->close();
    }
}
?>