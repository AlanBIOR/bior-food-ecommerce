<?php
// auth/update_password.php
session_start();
require_once '../src/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $user_id = $_SESSION['user_id'];

    // Validaciones básicas
    if (empty($new_pass) || strlen($new_pass) < 6) {
        header("Location: perfil.php?error=short");
        exit();
    }

    if ($new_pass !== $confirm_pass) {
        header("Location: perfil.php?error=mismatch");
        exit();
    }

    try {
        $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $stmt->execute([$hashed_pass, $user_id]);

        header("Location: perfil.php?success=pass_updated");
        exit();
    } catch (PDOException $e) {
        header("Location: perfil.php?error=db");
        exit();
    }
}