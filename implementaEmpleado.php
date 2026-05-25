<?php 
include("seguridad.php"); 
include("menu.php"); 
require_once("claseConexionEmpleado.php");
$objetoConexion = new claseConexionEmpleado();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['nombre'], $_POST['cargo'], $_POST['usuario'], $_POST['contrasena']);
    header("Location: implementaEmpleado.php"); exit();
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
    header("Location: implementaEmpleado.php"); exit();
}

$empleadoEditar = null;
if (isset($_GET['editar'])) {
    $empleadoEditar = $objetoConexion->seleccionarEmpleado($_GET['editar'])->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['cargo'], $_POST['usuario'], $_POST['contrasena']);
    header("Location: implementaEmpleado.php"); exit();
}

$recibeResultados = $objetoConexion->obtenerEmpleados();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Empleados</title>
</head>
<body>
    <h2>Formulario de Empleado</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $empleadoEditar['idEmpleado'] ?? '' ?>">
        <input type="text" name="nombre" placeholder="Nombre" required value="<?php echo $empleadoEditar['nombre'] ?? '' ?>">
        <input type="text" name="cargo" placeholder="Cargo" required value="<?php echo $empleadoEditar['cargo'] ?? '' ?>">
        <input type="text" name="usuario" placeholder="Usuario" required value="<?php echo $empleadoEditar['usuario'] ?? '' ?>">
        <input type="password" name="contrasena" placeholder="Contraseña" required value="<?php echo $empleadoEditar['contrasena'] ?? '' ?>">
        <button type="submit" name="<?php echo $empleadoEditar ? 'modificar' : 'guardar' ?>"><?php echo $empleadoEditar ? 'Modificar' : 'Guardar' ?></button>
    </form>

    <h2>Lista de Empleados</h2>
    <table border="1">
        <tr><th>ID</th><th>Nombre</th><th>Cargo</th><th>Usuario</th><th>Contraseña</th><th>Acciones</th></tr>
        <?php while ($registro = $recibeResultados->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $registro['idEmpleado']; ?></td>
                <td><?php echo $registro['nombre']; ?></td>
                <td><?php echo $registro['cargo']; ?></td>
                <td><?php echo $registro['usuario']; ?></td>
                <td><?php echo $registro['contrasena']; ?></td>
                <td>
                    <a href="?editar=<?php echo $registro['idEmpleado'] ?>">Editar</a>
                    <a href="?eliminar=<?php echo $registro['idEmpleado'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
