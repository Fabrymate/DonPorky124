<?php 
include("seguridad.php"); 
include("menu.php"); 

require_once("claseConexionFactura.php");
$obj = new claseConexionFactura();

// Lógica de eliminación
if(isset($_GET['eliminar'])) {
    $obj->eliminar($_GET['eliminar']);
    header("Location: implementaFactura.php");
    exit();
}

$edit = null;
if(isset($_GET['editar'])) {
    $res = $obj->seleccionarFactura($_GET['editar']);
    if($res) $edit = $res->fetch_assoc();
}

// Guardar modificaciones
if (isset($_POST['modificar'])) {
    $obj->modificar($_POST['id'], $_POST['numFactu'], $_POST['fecha'], $_POST['subtotal'], $_POST['total'], $_POST['idOrden']);
    header("Location: implementaFactura.php");
    exit(); 
}

$facturas = $obj->obtenerFacturas();
$ordenes = $obj->obtenerOrdenes();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Facturas | Don Porky</title>
</head>
<body>

    <h2> Registro de Facturas Generadas</h2>

    <!-- EL FORMULARIO SOLO APARECE SI SE VA A EDITAR ALGO -->
    <?php if ($edit): ?>
    <form method="POST">
        <h3>Modificar Datos de Factura</h3>
        <input type="hidden" name="id" value="<?php echo $edit['idFactura'] ?? '' ?>">
        
        <label>Número de Factura</label>
        <input type="text" name="numFactu" required value="<?php echo $edit['numFactu'] ?? '' ?>">
        
        <label>Fecha</label>
        <input type="datetime-local" name="fecha" required value="<?php echo isset($edit['fecha']) ? date('Y-m-d\TH:i', strtotime($edit['fecha'])) : ''; ?>">
        
        <label>Subtotal</label>
        <input type="number" step="0.01" name="subtotal" required value="<?php echo $edit['subtotal'] ?? '' ?>">
        
        <label>Total</label>
        <input type="number" step="0.01" name="total" required value="<?php echo $edit['total'] ?? '' ?>">
        
        <label>Orden Relacionada</label>
        <select name="idOrden" required>
            <?php while($o = $ordenes->fetch_assoc()){ ?>
                <option value="<?php echo $o['idOrden'] ?>" <?php if(($edit['idOrden']??'')==$o['idOrden']) echo 'selected'; ?>>Orden #<?php echo $o['idOrden'] ?></option>
            <?php } ?>
        </select>
        
        <button type="submit" name="modificar">ACTUALIZAR FACTURA</button>
        <a href="implementaFactura.php" style="display:block; text-align:center; margin-top:10px;">Cancelar</a>
    </form>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>N° Factura</th>
                <th>Fecha</th>
                <th>Subtotal</th>
                <th>Total</th>
                <th>Orden</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($f = $facturas->fetch_assoc()){ ?>
                <tr>
                    <td><b><?php echo $f['numFactu'] ?></b></td>
                    <td><?php echo date("d/m/Y H:i", strtotime($f['fecha'])); ?></td>
                    <td>$<?php echo number_format($f['subtotal'], 2); ?></td>
                    <td>$<?php echo number_format($f['total'], 2); ?></td>
                    <td>#<?php echo $f['nOrden'] ?></td>
                    <td>
                        <a href="?editar=<?php echo $f['idFactura'] ?>">✏️</a> 
                        <a href="?eliminar=<?php echo $f['idFactura'] ?>" onclick="return confirm('¿Eliminar factura?')">🗑️</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    </div> 
</div>

</body>
</html>
