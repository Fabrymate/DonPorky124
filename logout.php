<?php
session_start();
$_SESSION = array(); // Borra todas las variables de sesión en memoria
if (ini_get("session.use_cookies")) { // Borra la cookie de sesión del navegador
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy(); // Destruye la sesión en el servidor
header("Location: login.php");
exit();
?>
