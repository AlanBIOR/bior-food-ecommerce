<?php
// Validamos si la sesión ya está iniciada para evitar errores en PHP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
?>
<nav class="main-nav">
    <div class="nav-container">
        <a href="/index.php" class="logo">
            BIOR<span>Food</span>
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox">
        <label for="menu-toggle" class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <div class="nav-links">
            <a href="/alitas/alitas.php">Menú</a>
            <a href="/alitas/nosotros.php">Sobre Nosotros</a>
            <a href="/alitas/contacto.php">Contáctanos</a>

            <div class="auth-buttons">
                <?php if ($isLoggedIn): ?>
                    <div class="user-profile-dropdown" id="userDropdown">
                        <button class="btn-user-trigger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>Hola, <?php echo htmlspecialchars($username); ?></span>
                            <svg class="chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        
                        <div class="dropdown-menu">
                            <a href="/auth/perfil.php">Mi Perfil</a>
                            <a href="/auth/mis_pedidos.php">Mis Pedidos</a>
                            
                            <?php 
                            if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): 
                            ?>
                                <a href="/auth/configuracion.php">Panel Admin</a>
                            <?php endif; ?>
                            
                            <a href="/auth/logout.php" class="logout">Cerrar Sesión</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/auth/login.php" class="btn-login">Ingresar</a>
                    <a href="/auth/registro.php" class="btn-register">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>