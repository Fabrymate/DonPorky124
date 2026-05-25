<?php
// Incluye la clase de conexión para login (maneja funciones relacionadas a usuarios)
require_once("claseConexionLogin.php");

// Crea un objeto de la clase de conexión
$obj = new claseConexionLogin();

// Crea la conexión directa a la base de datos MySQL
// Parámetros: servidor, usuario, contraseña, base de datos
$mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");

// Inicializamos la variable $error vacía, se usará para mostrar mensajes de error en el login
$error = "";

// Verifica si se presionó el botón "INGRESAR" del formulario
if (isset($_POST['ingresar'])) {
    // Obtiene los valores ingresados en los campos de usuario y contraseña
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    
    // Consulta directa a la base de datos para verificar si existe el usuario con esa contraseña
    // Aquí se puede mejorar usando sentencias preparadas para seguridad (evitar SQL Injection)
    $res = $mysqli->query("SELECT * FROM Usuario WHERE user = '$user' AND pass = '$pass'");
    
    // Si la consulta devuelve algún registro (usuario existe y contraseña coincide)
    if ($res->num_rows > 0) {
        // Obtiene los datos del usuario como un arreglo asociativo
        $u = $res->fetch_assoc();
        
        // Inicia la sesión de PHP para guardar información del usuario
        session_start();
        
        // Guarda en variables de sesión la información del usuario para usar en otras páginas
        $_SESSION['idUsuario'] = $u['idUsuario']; // ID del usuario
        $_SESSION['rol'] = $u['idRol'];           // Rol del usuario (ej: admin, cliente)
        $_SESSION['user'] = $u['user'];           // Nombre de usuario
        $_SESSION['idReferencia'] = $u['idReferencia']; // Clave usada para sus pedidos
        
        // Redirige al usuario según su rol
        if($_SESSION['rol'] == 3) { // Si es rol 3 (cliente normal)
            header("Location: hacer_pedido.php"); // Lo envía a la página para hacer pedidos
        } else { // Si es otro rol (admin, chef, etc.)
            header("Location: implementaPlatillo.php"); // Lo envía a la página de administración de platillos
        }
        exit(); // Termina el script después de la redirección
    } else {
        // Si no se encuentra usuario o contraseña incorrecta, se muestra mensaje de error
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Don Porky</title>
    <!-- Enlaza el archivo de estilos CSS para el diseño del login -->
    <link rel="stylesheet" href="diseño.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh; margin:0;">
    <!-- Contenedor centrado del login -->
    <div style="width:100%; max-width:400px;">
        <!-- Header con el logo/nombre -->
        <div class="header"><h1>🐷 DON <span>PORKY</span></h1></div>
        
        <!-- Formulario de login, método POST para enviar datos de forma segura -->
        <form method="POST">
            <!-- Campo para usuario -->
            <input type="text" name="user" placeholder="Usuario" required>
            <!-- Campo para contraseña -->
            <input type="password" name="pass" placeholder="Contraseña" required>
            <!-- Botón para enviar formulario -->
            <button type="submit" name="ingresar">INGRESAR</button>
            
            <!-- Muestra mensaje de error si la variable $error tiene contenido -->
            <?php if($error) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
            
            <!-- Enlace para registrar un nuevo usuario -->
            <p style="text-align:center; margin-top:15px;">
                ¿Eres nuevo? <a href="registra_cliente.php">Regístrate aquí</a>
            </p>
        </form>
    </div>
</body>
</html>
