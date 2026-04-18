<?php
// auth/perfil.php
session_start();
require_once '../src/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /auth/login.php");
    exit();
}

// Obtenemos datos actualizados del usuario (Aseguramos que la columna sea 'puntos')
$stmt = $pdo->prepare("SELECT nombre, username, email, whatsapp, puntos FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Si por algo no encuentra al usuario (error raro de sesión), cerramos
if (!$user) {
    session_destroy();
    header("Location: /auth/login.php");
    exit();
}

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Mi Perfil | BIOR Food";
$pageDescription = "Gestiona tu información personal, revisa tus puntos BIOR acumulados y mantén tus datos de contacto actualizados para tus próximos pedidos.";
$pageKeywords = "perfil usuario, mis puntos bior, gestionar cuenta, alitas apizaco, bior food grill";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="profile-page dark-theme">
    <div class="profile-header-banner">
        <div class="container">
            <h1>Panel de Usuario</h1>
            <p>Bienvenido de vuelta, <span><?php echo htmlspecialchars($user['username']); ?></span></p>
        </div>
    </div>

    <div class="profile-grid container">
        <aside class="profile-sidebar">
            <div class="stats-card">
                <div class="points-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="8"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="label">Balance de Puntos</span>
                    <span class="value">$<?php echo number_format($user['puntos'], 2); ?></span>
                </div>
                <p class="stats-info">¡Tienes dinero electrónico! Úsalo para obtener descuentos en tus próximas alitas en Apizaco.</p>
                <a href="/alitas/alitas.php" class="btn-primary btn-sm" style="text-decoration: none; display: block; text-align: center; margin-top: 15px;">Ir al Menú</a>
            </div>
        </aside>

        <section class="profile-main">
            <?php if (isset($_GET['success']) || isset($_GET['error'])): ?>
            <div class="toast-overlay active" id="notificationToast">
                <div class="toast-content <?php echo isset($_GET['success']) ? 'toast-success' : 'toast-error'; ?>">
                    <div class="toast-icon">
                        <?php echo isset($_GET['success']) ? '✓' : '✕'; ?>
                    </div>
                    <div class="toast-body">
                        <p>
                            <?php 
                            if (isset($_GET['success'])) {
                                switch($_GET['success']) {
                                    case 'pass_updated': echo "¡Contraseña actualizada correctamente!"; break;
                                    case 'profile_updated': echo "¡Datos de perfil guardados!"; break;
                                    default: echo "¡Operación exitosa!";
                                }
                            } else {
                                echo "Hubo un error al procesar la solicitud.";
                            }
                            ?>
                        </p>
                    </div>
                    <button class="toast-close">&times;</button>
                </div>
            </div>
            <?php endif; ?>

            <form action="update_profile.php" method="POST" class="settings-card">
                <h3>Datos de la Cuenta</h3>
                <div class="form-grid">
                    <div class="input-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Nombre de Usuario</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Correo Electrónico</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="input-disabled">
                        <small style="color: #888;">El correo no puede ser modificado por seguridad.</small>
                    </div>
                    <div class="input-group">
                        <label>WhatsApp (Para entregas)</label>
                        <input type="tel" name="whatsapp" value="<?php echo htmlspecialchars($user['whatsapp']); ?>" placeholder="241 123 4567">
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="margin-top: 20px;">Guardar Cambios</button>
            </form>

            <form action="update_password.php" method="POST" class="settings-card security-section">
                <h3>Seguridad</h3>
                <div class="form-grid">
                    <div class="input-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="new_password" placeholder="Mínimo 8 caracteres">
                    </div>
                    <div class="input-group">
                        <label>Confirmar Contraseña</label>
                        <input type="password" name="confirm_password" placeholder="Repite tu contraseña">
                    </div>
                </div>
                <button type="submit" class="btn-outline" style="margin-top: 20px;">Actualizar Contraseña</button>
            </form>
        </section>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>