<?php 
include("seguridad.php"); 
include("menu.php"); 
?>

<?php
require_once("claseConexionCliente.php");
$objetoConexion = new claseConexionCliente();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar( $_POST['nombre'], $_POST['direccion']);
}

if (isset($_GET['eliminar']))
{
    $objetoConexion->eliminar($_GET['eliminar']);
}

$clienteEditar = null;
if (isset($_GET['editar']))
{
    $cliente = $objetoConexion->seleccionarCliente($_GET['editar']);
    $clienteEditar = $cliente->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['direccion']);
}

$recibeClientes = $objetoConexion->obtenerClientes();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Clientes</title>
</head>
<body>
    <h2>Formulario de Cliente</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $clienteEditar['idCliente'] ?? '' ?>">

        

        <input type="text" name="nombre" placeholder="Nombre" required
        value="<?php echo $clienteEditar['nombre'] ?? '' ?>">

        <input type="text" name="direccion" placeholder="Dirección" required
        value="<?php echo $clienteEditar['direccion'] ?? '' ?>">

        <?php if ($clienteEditar) { ?>
            <button type="submit" name="modificar">Modificar</button>
        <?php } else { ?>
            <button type="submit" name="guardar">Guardar</button>
        <?php } ?>
    </form>

    <h2>Lista de Clientes</h2>
    <table>
        <tr>
            <th>ID</th>
           
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
        <?php while ($cliente = $recibeClientes->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $cliente['idCliente']; ?></td>
           
                <td><?php echo $cliente['nombre']; ?></td>
                <td><?php echo $cliente['direccion']; ?></td>
                <td>
                    <a href="?editar=<?php echo $cliente['idCliente']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $cliente['idCliente']; ?>" 
                       onclick="return confirm('¿Desea eliminar este cliente?')">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>