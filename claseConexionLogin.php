<?php
class claseConexionLogin {
     private $host = "localhost";
    private $usuario = "root";
    private $password = "1234";
    private $bd = "Don_Porky";
    private $puerto = 3306;
    private $conexion;

    public function __construct() {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->bd);
    }

    public function login($user, $pass) {
        // Buscamos en la tabla Usuario que creamos en el SQL
        $sql = "SELECT * FROM Usuario WHERE user = '$user' AND pass = '$pass'";
        $res = $this->conexion->query($sql);
        
        if ($res->num_rows > 0) {
            $u = $res->fetch_assoc();
            session_start();
            $_SESSION['idUsuario'] = $u['idUsuario'];
            $_SESSION['rol'] = $u['idRol']; // Aquí guardamos si es 1, 2 o 3
            $_SESSION['user'] = $u['user'];
            return true;
        }
        return false;
    }
}
?>
