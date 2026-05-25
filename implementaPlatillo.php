<?php 
// Incluye seguridad: verifica que la sesión esté iniciada y protege la página
include("seguridad.php"); 

// Si el rol es 3 (cliente), lo redirige a hacer_pedido.php, porque esta página es solo para Admin/Empleado
if ($_SESSION['rol'] == 3) { 
    header("Location: hacer_pedido.php"); 
    exit(); 
}

// Incluye menú lateral o superior
include("menu.php"); 

// Incluye la clase de Platillo
require_once("claseConexionPlatillo.php");

// Crea objeto de conexión y manejo de platillos
$objetoConexion = new claseConexionPlatillo();


/* 
Este bloque es para agregar un nuevo platillo.
¿Qué hace?
- Detecta cuando presionas GUARDAR
- Toma los datos del formulario
- Llama a insertar() (que guarda en la Base de Datos)
*/
if (isset($_POST['guardar'])) {
    $objetoConexion->insertar($_POST['nombre'], $_POST['salsas'], $_POST['precio'], $_POST['stock']);
    header("Location: implementaPlatillo.php"); 
    exit();
}

// Bloque para eliminar platillo
if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminar($_GET['eliminar']);
    header("Location: implementaPlatillo.php"); 
    exit();
}

// Bloque para editar un platillo
$platilloEditar = null;
if (isset($_GET['editar'])) {
    $resultado = $objetoConexion->seleccionarPlatillo($_GET['editar']);
    $platilloEditar = $resultado->fetch_assoc();
}

// Bloque para modificar platillo ya existente
if (isset($_POST['modificar'])) {
    $objetoConexion->modificar($_POST['id'], $_POST['nombre'], $_POST['salsas'], $_POST['precio'], $_POST['stock']);
    header("Location: implementaPlatillo.php"); 
    exit();
}

/* 
Fila 1: ¿El usuario escribió algo en la barra de búsqueda?
Fila 2: Llama a la función buscarPlatillos() de tu clase, que filtra los platillos según lo que escribió el usuario.
Después del else: Si no hay búsqueda, simplemente obtiene todos los platillos de la base de datos.
*/
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $recibePlatillos = $objetoConexion->buscarPlatillos($_GET['buscar']);
} else {
    $recibePlatillos = $objetoConexion->obtenerPlatillos();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Menú | Don Porky</title>
</head>
<body>

    <h2>Gestión del Menú de Platillos</h2>

    <!-- Formulario para registrar o modificar un platillo -->
    <form method="POST"> 
        <!-- Indica que los datos del formulario se enviarán al servidor vía POST -->
        
        <!-- Título dinámico: si $platilloEditar existe, dice "Modificar", si no, "Registrar" -->
        <h3><?php echo $platilloEditar ? 'Modificar Platillo' : 'Registrar Nuevo Platillo'; ?></h3>

        <!-- Campo oculto con ID del platillo (solo se usa al editar) -->
        <input type="hidden" name="id" value="<?php echo $platilloEditar['idPlatillo'] ?? '' ?>">

        <!-- Si $platilloEditar existe, significa que estás editando -->
        <!-- Si no existe, estás registrando uno nuevo -->

        <label>Nombre del Platillo (Ej: Costilla BBQ, Chicharrones)</label>
        <input type="text" name="nombre" placeholder="Escriba el nombre del platillo..." required 
               value="<?php echo $platilloEditar['nombre'] ?? '' ?>">

        <label>Salsa / Descripción</label>
        <input type="text" name="salsas" placeholder="Ej: Picante, Dulce, Barbacoa..." required 
               value="<?php echo $platilloEditar['salsas'] ?? '' ?>">

        <label>Precio de Venta ($)</label>
        <input type="number" step="0.01" name="precio" placeholder="0.00" required 
               value="<?php echo $platilloEditar['precio'] ?? '' ?>">

        <label>Unidades en Inventario (Stock)</label>
        <input type="number" name="stock" placeholder="Cantidad disponible" required 
               value="<?php echo $platilloEditar['stock'] ?? '' ?>">

        <!-- Botón dinámico: si editando, modifica; si nuevo, guarda -->
        <button type="submit" name="<?php echo $platilloEditar ? 'modificar' : 'guardar' ?>">
            <?php echo $platilloEditar ? 'ACTUALIZAR DATOS' : 'GUARDAR EN EL MENÚ'; ?>
        </button>
        
        <!-- Enlace para cancelar edición -->
        <?php if($platilloEditar): ?>
            <a href="implementaPlatillo.php" style="display:block; text-align:center; margin-top:10px; color:red;">
                Cancelar Edición
            </a>
        <?php endif; ?>
    </form>
    <!-- Fin del formulario -->

    <!-- Tabla que muestra todos los platillos registrados -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Platillo</th>
                <th>Salsa</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($p = $recibePlatillos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $p['idPlatillo']; ?></td>
                <td><b><?php echo $p['nombre']; ?></b></td>
                <td><?php echo $p['salsas']; ?></td>
                <td>$<?php echo number_format($p['precio'], 2); ?></td>
                <td><?php echo $p['stock']; ?></td>
                <td>
                    <!-- Enlaces para editar o eliminar platillo -->
                    <a href="?editar=<?php echo $p['idPlatillo']; ?>">Editar</a>
                    <a href="?eliminar=<?php echo $p['idPlatillo']; ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
