<?php
session_start();

// 1. Evitar caché para que el botón "atrás" no rompa la sesión
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// 2. Si no hay sesión, al login
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit();
}

$rol = $_SESSION['rol'];
$pagina_actual = basename($_SERVER['PHP_SELF']);

// 3. CONTROL DE PERMISOS POR ROL
if ($rol == 3) { // CLIENTE
    // AGREGAMOS LOS NUEVOS ARCHIVOS A LA LISTA DE PERMITIDOS
    $permitidos = [
        'hacer_pedido.php', 
        'mis_pedidos.php', 
        'implementaPlatillo.php', // El cliente entra aquí pero el archivo ahora oculta el form
        'logout.php'
    ]; 
    
    if (!in_array($pagina_actual, $permitidos)) {
        // En lugar de un "die", lo mandamos a su página principal
        header("Location: hacer_pedido.php");
        exit();
    }
}

if ($rol == 2) { // EMPLEADO
    $prohibidos = ['implementaEmpleado.php', 'implementaCliente.php'];
    if (in_array($pagina_actual, $prohibidos)) {
        header("Location: implementaPlatillo.php");
        exit();
    }
}
?>
