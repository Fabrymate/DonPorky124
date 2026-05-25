<?php 

include("seguridad.php"); 
include("menu.php");

require_once("claseConexionCalidadControl.php");
$obj = new claseConexionCalidadControl();

// GUARDAR NUEVO
if(isset($_POST['guardar'])) {
    $obj->insertar($_POST['fechaRevision'], $_POST['estadoHigiene'], $_POST['idOrden']);
    header("Location: implementaCalidadControl.php");
    exit();
}

// ELIMINAR
if(isset($_GET['eliminar'])) {
    $obj->eliminar($_GET['eliminar']);
    header("Location: implementaCalidadControl.php");
    exit();
}

// SELECCIONAR PARA EDITAR
$edit = null;
if(isset($_GET['editar'])) {
    $res = $obj->seleccionarRevision($_GET['editar']);
    if($res) $edit = $res->fetch_assoc();
}

// MODIFICAR (Corregido para que limpie la URL al terminar)
if(isset($_POST['modificar'])) {
    $obj->modificar($_POST['id'], $_POST['fechaRevision'], $_POST['estadoHigiene'], $_POST['idOrden']);
    header("Location: implementaCalidadControl.php");
    exit();
}

$revisiones = $obj->obtenerRevisiones();
$ordenes = $obj->obtenerOrdenes();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calidad de Don Porky</title>
</head>
<body>

    <h2>Control de Calidad e Higiene</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $edit['idRevision'] ?? '' ?>">
        
        <label>Fecha de Revisión</label>
        <input type="date" name="fechaRevision" required value="<?php echo $edit['fechaRevision'] ?? '' ?>">
        
        <label>Estado de Higiene</label>
        <select name="estadoHigiene" required>
            <option value="">Seleccione Estado</option>
            <option value="Excelente" <?php if(($edit['estadoHigiene']??'')=='Excelente') echo 'selected'; ?>>Excelente (Todo impecable)</option>
            <option value="Bueno" <?php if(($edit['estadoHigiene']??'')=='Bueno') echo 'selected'; ?>>Bueno (Aceptable)</option>
            <option value="Regular" <?php if(($edit['estadoHigiene']??'')=='Regular') echo 'selected'; ?>>Regular (Requiere atención)</option>
        </select>
        
        <label>Vincular a Orden #</label>
        <select name="idOrden" required>
            <option value="">Seleccione Orden</option>
            <?php while($o = $ordenes->fetch_assoc()){ ?>
                <option value="<?php echo $o['idOrden'] ?>" <?php if(($edit['idOrden']??'')==$o['idOrden']) echo 'selected'; ?>>
                    Orden #<?php echo $o['idOrden'] ?> Total: $<?php echo $o['total'] ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="<?php echo $edit ? 'modificar' : 'guardar' ?>">
            <?php echo $edit ? 'actualizar revisión' : ' guardar revisión'; ?>
        </button>
        
        <?php if($edit): ?>
            <a href="implementaCalidadControl.php" style="display:block; text-align:center; margin-top:10px; color:#bc2c2c;">Cancelar Edición</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Estado Higiene</th>
                <th>Orden Asociada</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = $revisiones->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo date("d/m/Y", strtotime($r['fechaRevision'])); ?></td>
                    <td>
                        <span style="font-weight:bold; color: <?php echo ($r['estadoHigiene']=='Excelente') ? 'green' : 'orange'; ?>">
                            <?php echo $r['estadoHigiene']; ?>
                        </span>
                    </td>
                    <td><b>#<?php echo $r['nOrden']; ?></b></td>
                    <td>
                        <a href="?editar=<?php echo $r['idRevision']; ?>">Editar</a>
                        <a href="?eliminar=<?php echo $r['idRevision']; ?>" 
                           onclick="return confirm('¿Seguro que desea eliminar este reporte de calidad?')" 
                           style="background:#eee; color:#bc2c2c;">Borrar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
