<?php 
include("seguridad.php"); 
include("menu.php"); 
?>

<?php
require_once("claseConexionMesa.php");
$objetoConexion = new claseConexionMesa();

// Guardar datos
if (isset($_POST['guardar']))
{
    $objetoConexion->insertar($_POST['numMesa'], $_POST['estadoMesa']);
}

// Eliminar mesa
if (isset($_GET['eliminar']))
{
    $objetoConexion->eliminar($_GET['eliminar']);
}

// Seleccionar mesa para editar
$mesaEditar = null;
if (isset($_GET['editar']))
{
    $resultado = $objetoConexion->seleccionarMesa($_GET['editar']);
    $mesaEditar = $resultado->fetch_assoc();
}

// Guardar modificaciones
if (isset($_POST['modificar']))
{
    $objetoConexion->modificar($_POST['id'], $_POST['numMesa'], $_POST['estadoMesa']);
}

$recibeMesas = $objetoConexion->obtenerMesas();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Mesas</title>
</head>
<body>

<h2>Formulario de Mesa</h2>
<form method="POST" action="implementaMesa.php">
    <input type="hidden" name="id" value="<?php echo $mesaEditar['idMesa'] ?? '' ?>">

    <input type="number" name="numMesa" placeholder="Número de mesa" required
    value="<?php echo $mesaEditar['numMesa'] ?? '' ?>">

    <select name="estadoMesa" required>
        <option value="">Seleccione estado</option>
        <option value="Libre" <?php if (($mesaEditar['estadoMesa'] ?? '') == 'Libre') echo 'selected'; ?>>Libre</option>
        <option value="Ocupada" <?php if (($mesaEditar['estadoMesa'] ?? '') == 'Ocupada') echo 'selected'; ?>>Ocupada</option>
        <option value="Sucia" <?php if (($mesaEditar['estadoMesa'] ?? '') == 'Sucia') echo 'selected'; ?>>Sucia</option>
        <option value="En limpieza" <?php if (($mesaEditar['estadoMesa'] ?? '') == 'En limpieza') echo 'selected'; ?>>En limpieza</option>
    </select>
    
    <?php if ($mesaEditar) { ?>
        <button type="submit" name="modificar">Modificar</button>
    <?php } else { ?>
        <button type="submit" name="guardar">Guardar</button>
    <?php } ?>
    </form>

<h2>Lista de Mesas</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Número de Mesa</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>
    <?php while ($mesa = $recibeMesas->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $mesa['idMesa']; ?></td>
            <td><?php echo $mesa['numMesa']; ?></td>
            <td><?php echo $mesa['estadoMesa']; ?></td>
            <td>
                <a href="?editar=<?php echo $mesa['idMesa']; ?>">Editar</a>
                <a href="?eliminar=<?php echo $mesa['idMesa']; ?>" 
                   onclick="return confirm('¿Desea eliminar esta mesa?')">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
