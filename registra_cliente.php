<?php
$mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");

if (isset($_POST['registrar'])) {
    $dui = $_POST['dui'];
    $nombre = $_POST['nombre'];
    $dir = $_POST['direccion'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // 1. Verificar si el usuario ya existe (evita error de campo UNIQUE)
    $query = "SELECT idUsuario FROM Usuario WHERE user = '$user'";
    $result = $mysqli->query($query);

    if ($result->num_rows > 0) {
        echo "<script>alert('El nombre de usuario ya existe');</script>";
    } else {
        // 2. Insertar en Cliente
        $sqlC = "INSERT INTO Cliente (dui, nombre, direccion) VALUES ('$dui', '$nombre', '$dir')";
        
        if ($mysqli->query($sqlC)) {
            $idRef = $mysqli->insert_id; // ID generado para el cliente
            
            // 3. Insertar en Usuario vinculando el ID (Rol 3 = Cliente)
            $sqlU = "INSERT INTO Usuario (user, pass, idRol, idReferencia) 
                     VALUES ('$user', '$pass', 3, $idRef)";
            
            if ($mysqli->query($sqlU)) {
                echo "<script>alert('Registro exitoso'); window.location='login.php';</script>";
            } else {
                echo "Error en Usuario: " . $mysqli->error;
            }
        } else {
            echo "Error en Cliente: " . $mysqli->error;
        }
    }
}
?>


<!DOCTYPE html>
<html>
    <head>
    <title>Login - Don Porky</title>
    <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <h2>Registro de Clientes Nuevos</h2>
    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="text" name="direccion" placeholder="Dirección" required><br>
        <input type="text" name="user" placeholder="Usuario deseado" required><br>
        <input type="password" name="pass" placeholder="Contraseña (8 digitos min)" required><br>
        <button type="submit" name="registrar">Crear mi cuenta</button>
    </form>
</body>
</html>
