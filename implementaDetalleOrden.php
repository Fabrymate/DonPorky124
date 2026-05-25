<?php 
include("seguridad.php"); 
include("menu.php"); 
?>

<?php
require_once("claseConexionDetalleOrden.php");
$objetoConexion = new claseConexionDetalleOrden();

if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['cantidad'], $_POST['precioUnitario'], $_POST['idOrden'], $_POST['idPlatillo']);
}

if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$detalleEditar = null;
if (isset($_GET['editar'])) {
    $resultado = $objetoConexion->seleccionarDetalle($_GET['editar']);
    $detalleEditar = $resultado->fetch_assoc();
}

if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['cantidad'], $_POST['precioUnitario'], $_POST['idOrden'], $_POST['idPlatillo']);
}

$recibeDetalles = $objetoConexion->obtenerDetalles();
$ordenes = $objetoConexion->obtenerListado("Orden");
$platillos = $objetoConexion->obtenerListado("Platillo");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Detalle de Orden</title>
</head>
<body>

<h2>Detalle de Orden</h2>
<form method="POST" action="implementaDetalleOrden.php">
    <input type="hidden" name="id" value="<?php echo $detalleEditar['idDetalle'] ?? '' ?>">

    <select name="idOrden" required>
        <option value="">Seleccione Orden</option>
        <?php while($o = $ordenes->fetch_assoc()) { ?>
            <option value="<?php echo $o['idOrden']; ?>" <?php if(($detalleEditar['idOrden']??'')==$o['idOrden']) echo 'selected'; ?>>Orden #<?php echo $o['idOrden']; ?></option>
        <?php } ?>
    </select>

    <select name="idPlatillo" required>
        <option value="">Seleccione Platillo</option>
        <?php while($p = $platillos->fetch_assoc()) { ?>
            <option value="<?php echo $p['idPlatillo']; ?>" <?php if(($detalleEditar['idPlatillo']??'')==$p['idPlatillo']) echo 'selected'; ?>><?php echo $p['nombre']; ?> ($<?php echo $p['precio']; ?>)</option>
        <?php } ?>
    </select>

    <input type="number" name="cantidad" placeholder="Cantidad" required value="<?php echo $detalleEditar['cantidad'] ?? '' ?>">
    <input type="number" step="0.01" name="precioUnitario" placeholder="Precio Unitario" required value="<?php echo $detalleEditar['precioUnitario'] ?? '' ?>">

    <button type="submit" name="<?php echo $detalleEditar ? 'modificar' : 'guardar'; ?>">
        <?php echo $detalleEditar ? 'Modificar' : 'Guardar'; ?>
    </button>
</form>

<h2>Lista de Detalles</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Orden #</th>
        <th>Platillo</th>
        <th>Cantidad</th>
        <th>P. Unitario</th>
        <th>Subtotal</th>
        <th>Acciones</th>
    </tr>
    <?php while ($det = $recibeDetalles->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $det['idDetalle']; ?></td>
            <td><?php echo $det['nOrden']; ?></td>
            <td><?php echo $det['platillo']; ?></td>
            <td><?php echo $det['cantidad']; ?></td>
            <td>$<?php echo $det['precioUnitario']; ?></td>
            <td>$<?php echo $det['cantidad'] * $det['precioUnitario']; ?></td>
            <td>
                <a href="?editar=<?php echo $det['idDetalle']; ?>">Editar</a>
                <a href="?eliminar=<?php echo $det['idDetalle']; ?>" onclick="return confirm('¿Eliminar detalle?')">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
