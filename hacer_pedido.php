<?php 
// Incluye el archivo de seguridad, normalmente verifica si hay sesión iniciada y protege la página
include("seguridad.php"); 

// Incluye el menú principal de la página (barra de navegación o menú lateral)
include("menu.php"); 

// Incluye la clase de conexión y funciones para manejar los platillos
require_once("claseConexionPlatillo.php");

// Crea un objeto de la clase Platillo para usar sus métodos (como obtener platillos)
$objP = new claseConexionPlatillo();

// Conexión directa a la base de datos MySQL
$mysqli = new mysqli("localhost", "root", "1234", "Don_Porky");

// Verifica si se presionó el botón "pedir" del formulario
if (isset($_POST['pedir'])) {
    // Obtiene los datos enviados desde el formulario
    $idPlatillo = $_POST['idPlatillo'];          // ID del platillo que se desea pedir
    $cantidad = $_POST['cantidad'];              // Cantidad que quiere el cliente
    $salsaElegida = $_POST['salsa_cliente'];    // Salsa elegida por el cliente
    $idCliente = $_SESSION['idReferencia'];     // ID del cliente desde sesión (clave para pedidos) 
    
    // Consulta para obtener precio, stock y nombre del platillo seleccionado
    $res = $mysqli->query("SELECT precio, stock, nombre FROM Platillo WHERE idPlatillo = $idPlatillo");
    $pData = $res->fetch_assoc(); // Obtiene los datos como arreglo asociativo
    $precioReal = $pData['precio'];             // Precio del platillo
    $nuevoStock = $pData['stock'] - $cantidad;  // Calcula el stock restante después del pedido

    // Verifica si hay suficiente stock
    if ($nuevoStock < 0) {
        // Muestra alerta si no hay stock suficiente
        echo "<script>alert('No hay suficiente stock disponible.');</script>";
    } else {
        // Calcula el total del pedido automatico 
        $total = $cantidad * $precioReal;
        
        // 1. Inserta la orden en la tabla Orden
        // Valores: fecha actual (NOW), total calculado, estado, idCliente y idMesa (por defecto 1)
        $mysqli->query("INSERT INTO Orden (fecha, total, estado, idCliente, idMesa) 
                        VALUES (NOW(), $total, 'En preparación', $idCliente, 1)");
        
        // Obtiene el ID de la orden recién insertada
        $idOrden = $mysqli->insert_id;

        // 2. Genera automáticamente la factura
        $numF = "FAC-C-" . $idOrden;      // Número de factura con prefijo "FAC-C-" + ID de orden
        $sub = $total / 1.13;             // Calcula subtotal asumiendo 13% de IVA incluido
        
        // Inserta la factura en la tabla Factura
        $mysqli->query("INSERT INTO Factura (numFactu, fecha, subtotal, total, idOrden) 
                        VALUES ('$numF', NOW(), $sub, $total, $idOrden)");
        
        // Inserta los detalles del pedido en detalleOrden
        $mysqli->query("INSERT INTO detalleOrden (cantidad, precioUnitario, idOrden, idPlatillo, salsa) 
                        VALUES ($cantidad, $precioReal, $idOrden, $idPlatillo, '$salsaElegida')");

        // Actualiza el stock del platillo en la tabla Platillo
        $mysqli->query("UPDATE Platillo SET stock = $nuevoStock WHERE idPlatillo = $idPlatillo");

        // Muestra alerta de éxito y redirige a la página de mis pedidos
        echo "<script>alert('Pedido realizado exitosamente'); window.location='mis_pedidos.php';</script>";
    }
}

// Obtiene todos los platillos para mostrarlos en la página
$platillos = $objP->obtenerPlatillos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hacer Pedido | Don Porky</title>
</head>
<body>
<div class="content">
    <h2>Nuestra Carta - Realizar Pedido</h2>
    
    <!-- Grid para mostrar los platillos de manera responsiva -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
        
        <!-- Itera sobre cada platillo obtenido desde la base de datos -->
        <?php while($p = $platillos->fetch_assoc()): ?>
            <div style="background:white; padding:20px; border-radius:25px; border:5px solid #1a1a1a;">
                <!-- Nombre del platillo en mayúsculas -->
                <h3><?php echo strtoupper($p['nombre']); ?></h3>
                
                <!-- Precio formateado a 2 decimales -->
                <p style="font-size: 1.5rem; margin: 10px 0;">$<?php echo number_format($p['precio'], 2); ?></p>
                
                <!-- Muestra la cantidad disponible en stock -->
                <p>Disponibles: <?php echo $p['stock']; ?></p>
                
                <!-- Formulario para realizar el pedido -->
                <form method="POST">
                    <!-- Campo oculto con el ID del platillo -->
                    <input type="hidden" name="idPlatillo" value="<?php echo $p['idPlatillo']; ?>">
                    
                    <!-- Selector de salsas -->
                    <label>Elige tu Salsa:</label>
                    <select name="salsa_cliente" required>
                        <?php 
                        // Convierte la cadena de salsas en un arreglo y crea opciones
                        $listaSalsas = explode(", ", $p['salsas']); 
                        foreach($listaSalsas as $s) { echo "<option value='$s'>$s</option>"; }
                        ?>
                    </select>

                    <!-- Campo para cantidad -->
                    <label>Cantidad:</label>
                    <input type="number" name="cantidad" value="1" min="1" max="<?php echo $p['stock']; ?>" required>

                    <!-- Botón para confirmar pedido -->
                    <button type="submit" name="pedir">CONFIRMAR PEDIDO</button>
                </form>
            </div>
        <?php endwhile; ?>
        
    </div>
</div>
</body>
</html>
