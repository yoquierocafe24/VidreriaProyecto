<?php
// layouts/sidebar.php
$active = $active ?? '';
?>
<div class="sidebar">
    <div class="sidebar-brand px-3 pb-3">
        <h4 class="mb-0">🔷 VIDRIOS GEORGE</h4>
        <small>Sistema ERP</small>
    </div>

    <nav class="nav flex-column px-2">

        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>"
           href="/Vidreria/dashboard.php">
           <i class="ri-home-5-fill me-2"></i>Inicio
        </a>

        <a class="nav-link <?= $active === 'inventario' ? 'active' : '' ?>"
           href="/Vidreria/inventario/ver.php">
           <i class="ri-stack-fill me-2"></i>Inventario
        </a>

        <a class="nav-link <?= $active === 'productos' ? 'active' : '' ?>"
           href="/Vidreria/productos/listar.php">
           <i class="ri-box-3-fill me-2"></i>Productos
        </a>

        <a class="nav-link <?= $active === 'entradas' ? 'active' : '' ?>"
           href="/Vidreria/entradas/listar.php">
           <i class="ri-login-circle-fill me-2"></i>Entradas
        </a>

        <a class="nav-link <?= $active === 'salidas' ? 'active' : '' ?>"
           href="/Vidreria/salidas/listar.php">
           <i class="ri-logout-circle-fill me-2"></i>Salidas
        </a>

        <a class="nav-link <?= $active === 'empleados' ? 'active' : '' ?>"
            href="/Vidreria/empleados/listar.php">
            <i class="ri-user-settings-fill me-2"></i>Empleados
         </a>


        <a class="nav-link <?= $active === 'reportes' ? 'active' : '' ?>"
           href="/Vidreria/reportes.php">
           <i class="ri-bar-chart-2-fill me-2"></i>Reportes
        </a>

        <a class="nav-link <?= $active === 'clientes' ? 'active' : '' ?>"
            href="/Vidreria/clientes/listar.php">
            <i class="ri-user-3-fill me-2"></i>Clientes
         </a>

        <a class="nav-link text-danger mt-3"
           href="/Vidreria/logout.php">
           <i class="ri-logout-box-r-line me-2"></i>Cerrar sesión
        </a>
        

    </nav>
</div>
