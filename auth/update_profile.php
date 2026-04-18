<?php
// auth/update_profile.php
session_start();
require_once '../src/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $username = trim($_POST['username']);
    $whatsapp = trim($_POST['whatsapp']);
    $user_id = $_SESSION['user_id'];

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, username = ?, whatsapp = ? WHERE id = ?");
        $stmt->execute([$nombre, $username, $whatsapp, $user_id]);

        // Actualizamos la sesión para que el "Hola, User" del Nav cambie al instante
        $_SESSION['username'] = $username;

        header("Location: perfil.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: perfil.php?error=db");
        exit();
    }
}