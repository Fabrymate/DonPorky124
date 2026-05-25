<?php
class claseConexionEmpleado {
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

    public function obtenerEmpleados() {
        return $this->conexion->query("SELECT * FROM Empleado");
    }

    public function insertar($nombre, $cargo, $usuario, $contrasena) {
        // 1. Guardar en tabla Empleado
        $sql1 = "INSERT INTO Empleado (nombre, cargo, usuario, contrasena) VALUES ('$nombre', '$cargo', '$usuario', '$contrasena')";
        if ($this->conexion->query($sql1)) {
            $idRef = $this->conexion->insert_id;
            // 2. Guardar en tabla Usuario para el LOGIN (Rol 2 = Empleado)
            $sql2 = "INSERT INTO Usuario (user, pass, idRol, idReferencia) VALUES ('$usuario', '$contrasena', 2, $idRef)";
            return $this->conexion->query($sql2);
        }
        return false;
    }

    public function eliminar($id) {
        // Primero borramos el acceso y luego al empleado por integridad
        $this->conexion->query("DELETE FROM Usuario WHERE idReferencia=$id AND idRol=2");
        return $this->conexion->query("DELETE FROM Empleado WHERE idEmpleado=$id");
    }

    public function seleccionarEmpleado($id) {
        return $this->conexion->query("SELECT * FROM Empleado WHERE idEmpleado=$id");
    }

    public function modificar($id, $nombre, $cargo, $usuario, $contrasena) {
        // 1. Modificar tabla Empleado
        $sql1 = "UPDATE Empleado SET nombre='$nombre', cargo='$cargo', usuario='$usuario', contrasena='$contrasena' WHERE idEmpleado=$id";
        if ($this->conexion->query($sql1)) {
            // 2. Modificar tabla Usuario para que el Login se actualice también
            $sql2 = "UPDATE Usuario SET user='$usuario', pass='$contrasena' WHERE idReferencia=$id AND idRol=2";
            return $this->conexion->query($sql2);
        }
        return false;
    }

    public function cerrarConexion() {
        $this->conexion->close();
    }
}
?>
