<?php
// 1. Iniciamos la sesión ANTES de cualquier código HTML
session_start();

// Si el usuario ya inició sesión antes, lo mandamos directo al menú para que no vea el login
if (isset($_SESSION['user_id'])) {
    header("Location: /alitas/alitas.php");
    exit();
}

require_once '../src/config/database.php';

$mensajeError = "";

// 2. Lógica de Autenticación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Le llamamos 'identificador' porque puede ser Email o Username
    $identificador = trim($_POST['identificador']); 
    $password = $_POST['password'];

    try {
        // Buscamos si existe alguien con ese correo o username
        $sql = "SELECT id, username, password_hash, rol, puntos_cashback FROM usuarios WHERE email = ? OR username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$identificador, $identificador]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si el usuario existe Y la contraseña hace match con el Hash...
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // ¡LOGIN EXITOSO! Guardamos sus datos en la memoria del servidor (Sesión)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['rol'] = $user['rol']; // Para saber si eres tú (admin) o un cliente normal
            $_SESSION['puntos'] = $user['puntos_cashback'];

            // Lo mandamos directo a comprar sus alitas
            header("Location: /alitas/alitas.php");
            exit();

        } else {
            // Ciberseguridad: Nunca decimos "El correo no existe" o "La contraseña está mal". 
            // Usamos un mensaje genérico para no darle pistas a los hackers.
            $mensajeError = "<p class='error'>Credenciales incorrectas. Verifica tus datos.</p>";
        }
    } catch (PDOException $e) {
        $mensajeError = "<p class='error'>Error de conexión al servidor. Intenta más tarde.</p>";
    }
}

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Iniciar Sesión | BIOR Food & Grill";
$pageDescription = "Accede a tu cuenta de BIOR Food para ordenar tus alitas, revisar tu historial de pedidos y usar tus puntos acumulados.";
$pageKeywords = "login bior food, iniciar sesión, cuenta bior, pedir alitas, puntos bior";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "website";

// 3. Renderizamos la Vista
include '../src/components/head.php';
?>

<body class="auth-page dark-theme">
    <div class="auth-container">
        <header class="auth-header">
            <a href="/index.php" class="logo">BIOR<span>Food</span></a>
            <h1>Bienvenido de vuelta</h1>
            <p>Ingresa para ver tus puntos y hacer un pedido.</p>
        </header>

        <?php echo $mensajeError; ?>

        <form action="login.php" method="POST" class="auth-form">
            <div class="input-group">
                <label for="identificador">Usuario o Correo Electrónico</label>
                <input type="text" name="identificador" id="identificador" placeholder="Ej. AlitasLover24 o correo@ejemplo.com" required>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-primary">Iniciar Sesión</button>
        </form>

        <footer class="auth-footer">
            <p>¿Aún no eres parte de la familia? <a href="registro.php">Regístrate aquí</a></p>
        </footer>
    </div>
</body>
</html>