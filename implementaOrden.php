<?php 
include("seguridad.php"); 
include("menu.php"); 
require_once("claseConexionOrden.php");
$objetoConexion = new claseConexionOrden();
$mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");

if (isset($_POST['guardar'])) {
    $mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");
    
    $fecha = $_POST['fecha'];
    $total = $_POST['total'];
    $estado = $_POST['estado'];
    $idCli = $_POST['idCliente'];
    $idEmp = $_POST['idEmpleado'];
    $idMesa = $_POST['idMesa'];

    // Insertamos directo para no perder el ID
    $sqlOrden = "INSERT INTO Orden (fecha, total, estado, idCliente, idEmpleado, idMesa) 
                 VALUES ('$fecha', $total, '$estado', $idCli, $idEmp, $idMesa)";
    
    if($mysqli->query($sqlOrden)) {
        $idOrdenCreada = $mysqli->insert_id; // Aquí sí funciona porque es la misma conexión
        $numFactu = "FAC-" . str_pad($idOrdenCreada, 5, "0", STR_PAD_LEFT); 
        $subtotal = $total / 1.13; 
        
        $mysqli->query("INSERT INTO Factura (numFactu, fecha, subtotal, total, idOrden) 
                        VALUES ('$numFactu', '$fecha', $subtotal, $total, $idOrdenCreada)");
        
        header("Location: implementaOrden.php"); 
        exit();
    }
}


if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
}

$recibeOrdenes = $objetoConexion->obtenerOrdenes();
$clientes = $objetoConexion->obtenerListado("Cliente");
$empleados = $objetoConexion->obtenerListado("Empleado");
$mesas = $objetoConexion->obtenerListado("Mesa");
$platillos = $objetoConexion->obtenerListado("Platillo"); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Orden Inteligente | Don Porky</title>
    <script>
        function actualizarPrecio() {
            var select = document.getElementById("selectPlatillo");
            var precio = select.options[select.selectedIndex].getAttribute("data-precio");
            var stock = select.options[select.selectedIndex].getAttribute("data-stock");
            
            document.getElementById("precioUnitario").value = precio;
            document.getElementById("infoStock").innerHTML = "Stock: " + stock;
            document.getElementById("cantInput").max = stock;
            calcularTotal();
        }

        function calcularTotal() {
            var precio = document.getElementById("precioUnitario").value;
            var cantidad = document.getElementById("cantInput").value;
            document.getElementById("totalInput").value = (precio * cantidad).toFixed(2);
        }
    </script>
</head>
<body>

<div class="content">
    <h2> Nueva Orden Directa</h2>
    
    <form method="POST">
        <label>Fecha</label>
        <input type="datetime-local" name="fecha" required value="<?php echo date('Y-m-d\TH:i'); ?>">

        <label>Seleccionar Platillo (Autocompleta precio)</label>
        <select id="selectPlatillo" onchange="actualizarPrecio()" required>
            <option value="">Seleccione</option>
            <?php while($p = $platillos->fetch_assoc()): ?>
                <option value="<?php echo $p['idPlatillo']; ?>" data-precio="<?php echo $p['precio']; ?>" data-stock="<?php echo $p['stock']; ?>">
                    <?php echo $p['nombre']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <small id="infoStock" style="color:red; font-weight:bold;"></small>

        <div style="display:flex; gap:10px;">
            <input type="number" id="precioUnitario" placeholder="Precio" readonly style="background:#eee;">
            <input type="number" id="cantInput" name="cantidad" value="1" min="1" oninput="calcularTotal()" required>
        </div>

        <label>Total de la Orden</label>
        <input type="number" step="0.01" name="total" id="totalInput" readonly style="background:#fff5d7; font-weight:bold;">

        <label>Estado / Cliente / Mesa</label>
        <select name="estado" required>
            <option value="En preparación">En preparación</option>
        
        </select>

        <select name="idCliente" required>
            <?php while($c = $clientes->fetch_assoc()) echo "<option value='".$c['idCliente']."'>".$c['nombre']."</option>"; ?>
        </select>

        <select name="idMesa" required>
            <?php while($m = $mesas->fetch_assoc()) echo "<option value='".$m['idMesa']."'>Mesa #".$m['numMesa']."</option>"; ?>
        </select>

        <input type="hidden" name="idEmpleado" value="1">
        
        <button type="submit" name="guardar">GUARDAR Y FACTURAR</button>
    </form>

    <h2>Lista de Órdenes</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Cliente</th>
            <th>Acciones</th>
        </tr>
        <?php while ($orden = $recibeOrdenes->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $orden['idOrden']; ?></td>
                <td><?php echo $orden['fecha']; ?></td>
                <td>$<?php echo $orden['total']; ?></td>
                <td><b><?php echo $orden['estado']; ?></b></td>
                <td><?php echo $orden['cliente']; ?></td>
                <td>
                    <a href="implementaFactura.php?editar=true&idOrden=<?php echo $orden['idOrden']; ?>" style="background:#28a745; color:white;">Factura</a>
                    <a href="?eliminar=<?php echo $orden['idOrden']; ?>" onclick="return confirm('¿Borrar?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

    </div> <!-- content -->
</div> <!-- main-wrapper -->
</body>
</html>              
