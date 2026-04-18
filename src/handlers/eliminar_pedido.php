<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /index.php");
    exit();
}

$id = $_GET['id'];

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../../auth/configuracion.php#pedidos");
exit();