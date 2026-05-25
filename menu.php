<?php
// Verifica si la sesión ya está iniciada; si no, la inicia
// Esto evita errores de índice cuando se accede a $_SESSION['rol']
if (!isset($_SESSION['rol'])) {
    session_start();
}
?>
<!-- Enlaza el archivo de estilos CSS para el diseño del menú y la página -->
<link rel="stylesheet" href="diseño.css">

<!-- Contenedor principal de toda la página -->
<div class="main-wrapper">

    <!-- Barra lateral (sidebar) -->
    <nav class="sidebar">
        <!-- Logo o título del sitio -->
        <h1>🐷 DON <span>PORKY</span></h1>
        
        <p>Menú de Usuario</p>
        
        <!-- Enlace visible para todos los usuarios: hacer pedido -->
        <a href="hacer_pedido.php">Hacer Pedido</a>
        
        <!-- Solo clientes (rol = 3) pueden ver "Mis Pedidos" -->
        <?php if ($_SESSION['rol'] == 3): ?>
            <a href="mis_pedidos.php"> Mis Pedidos</a>
        <?php endif; ?>

        <!-- Solo Admin y Empleados (rol 1 o 2) ven la sección de administración -->
        <?php if ($_SESSION['rol'] <= 2): ?>
            <p>Administración</p>
            <a href="implementaPlatillo.php"> Gestionar Menú</a>
            <a href="implementaMesa.php"> Mesas</a>
            <a href="implementaOrden.php"> Órdenes</a>
            <a href="implementaFactura.php"> Facturas</a>
        <?php endif; ?>

        <!-- Solo Admin (rol = 1) ve la sección de configuración -->
        <?php if ($_SESSION['rol'] == 1): ?>
            <p>Configuración</p>
            <a href="implementaEmpleado.php"> Personal</a>
            <a href="implementaCliente.php"> Lista Clientes</a>
            <a href="implementaCalidadControl.php"> Calidad</a>
        <?php endif; ?>

        <!-- Botón para cerrar sesión, disponible para todos -->
        <a href="logout.php" class="logout-btn"> Cerrar Sesión</a>
        
        <!-- Mensaje de bienvenida en la parte inferior de la barra lateral -->
        <div style="margin-top: auto; padding: 10px; font-size: 0.8rem; color: #ffcc00; text-align: center;">
            Hola, <b><?php echo $_SESSION['user']; ?></b>
        </div>
    </nav>
    
    <!-- Contenedor principal de contenido (lado derecho de la barra lateral) -->
    <div class="content">
