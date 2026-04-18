<?php
// auth/logout.php
session_start();

// 1. Vaciamos y destruimos la sesión en el servidor
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// 2. Limpiamos el localStorage y redirigimos mediante JS
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cerrando Sesión...</title>
</head>
<body>
    <script>
        // Limpiamos el carrito del navegador
        localStorage.removeItem('bior_cart');
        // Redirigimos al index
        window.location.href = "../index.php";
    </script>
</body>
</html>