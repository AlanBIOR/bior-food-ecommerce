<?php
// 1. FUNDAMENTAL: Iniciamos sesión al principio del archivo para poder pasar variables entre recargas
session_start(); 

require_once '../src/config/database.php';

$mensajeError = "";
$mostrarModal = false;
$usernameCreado = "";

// 2. Comprobamos si venimos de un registro exitoso (después de la redirección)
if (isset($_SESSION['registro_exitoso']) && $_SESSION['registro_exitoso'] === true) {
    $mostrarModal = true;
    $usernameCreado = $_SESSION['username_creado'];
    
    // IMPORTANTE: Borramos las variables de sesión inmediatamente. 
    // Así, si vuelven a recargar la página, el Pop-up ya no sale.
    unset($_SESSION['registro_exitoso']);
    unset($_SESSION['username_creado']);
}

// 3. Lógica de procesamiento cuando se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = trim($_POST['nombre']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $whatsapp = trim($_POST['whatsapp']);
    $password = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nombre, username, email, whatsapp, password_hash) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$nombre, $username, $email, $whatsapp, $password_hash])) {
            // PATRÓN PRG: En lugar de mostrar el éxito aquí, lo guardamos en sesión
            $_SESSION['registro_exitoso'] = true;
            $_SESSION['username_creado'] = $username;
            
            // REDIRECCIÓN MAGISTRAL: Forzamos al navegador a hacer un GET a esta misma página
            header("Location: registro.php");
            exit(); // Detenemos la ejecución del script aquí mismo
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $mensajeError = "<p class='error'>El usuario, correo o WhatsApp ya están registrados.</p>";
        } else {
            $mensajeError = "<p class='error'>Error en el servidor. Intenta más tarde.</p>";
        }
    }
}

$pageTitle = "Registro | BIOR Food & Grill";
include '../src/components/head.php';
?>

<body class="auth-page dark-theme">
    <div class="auth-container">
        <header class="auth-header">
            <a href="/index.php" class="logo">BIOR<span>Food</span></a>
            <h1>Crear Cuenta</h1>
            <p>Únete para acumular puntos y obtener cashback.</p>
        </header>

        <?php echo $mensajeError; ?>

        <form action="registro.php" method="POST" class="auth-form">
            <div class="input-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ej. Juan Pérez" required>
            </div>

            <div class="input-group">
                <label for="username">Usuario (Nickname)</label>
                <input type="text" name="username" id="username" placeholder="Ej. AlitasLover24" required>
            </div>

            <div class="input-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" placeholder="cliente@correo.com" required>
            </div>

            <div class="input-group">
                <label for="whatsapp">WhatsApp (10 dígitos)</label>
                <input type="tel" name="whatsapp" id="whatsapp" placeholder="2411234567" required>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-primary">Registrarse</button>
        </form>

        <footer class="auth-footer">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></p>
        </footer>
    </div>

    <?php if ($mostrarModal): ?>
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="icon-container">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h2>¡Cuenta Creada!</h2>
            <p>¡Bienvenido a la familia, <strong><?php echo htmlspecialchars($usernameCreado); ?></strong>! Ya puedes iniciar sesión.</p>
            
            <a href="login.php" class="btn-primary" style="display: block; text-align: center; text-decoration: none;">
                Ir a Iniciar Sesión
            </a>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>