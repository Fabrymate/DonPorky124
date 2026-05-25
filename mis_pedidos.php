<?php 
include("seguridad.php"); 
include("menu.php"); 
$mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");

$idRef = $_SESSION['idReferencia'];

// Consulta que ya jala la columna 'salsa' que agregamos
$sql = "SELECT o.idOrden, o.fecha, o.total, o.estado, p.nombre, d.salsa, d.cantidad 
        FROM Orden o 
        INNER JOIN detalleOrden d ON o.idOrden = d.idOrden 
        INNER JOIN Platillo p ON d.idPlatillo = p.idPlatillo 
        WHERE o.idCliente = $idRef 
        ORDER BY o.idOrden DESC";

$misPedidos = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pedidos | Don Porky</title>
</head>
<body>
<div class="content">
    <h2>Mi Historial de Pedidos</h2>
    <table>
        <thead>
            <tr>
                <th>Orden #</th>
                <th>Platillo</th>
                <th>Salsa</th>
                <th>Cant.</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if($misPedidos && $misPedidos->num_rows > 0): ?>
                <?php while($row = $misPedidos->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['idOrden']; ?></td>
                        <td><?php echo $row['nombre']; ?></td>
                        <td><?php echo $row['salsa']; ?></td>
                        <td><?php echo $row['cantidad']; ?></td>
                        <td>$<?php echo number_format($row['total'], 2); ?></td>
                        <td><?php echo $row['estado']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No tienes pedidos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div></div>
</body>
</html>
