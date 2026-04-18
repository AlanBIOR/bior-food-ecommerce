<?php
session_start();
require_once '../config/database.php';

// Seguridad: Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 1. Opcional: Borrar imagen del servidor si existe
        $stmtImg = $pdo->prepare("SELECT imagen FROM productos WHERE id = ?");
        $stmtImg->execute([$id]);
        $prod = $stmtImg->fetch();
        
        if ($prod && $prod['imagen'] && $prod['imagen'] != 'default.jpg') {
            $rutaImg = "../../assets/img/products/" . $prod['imagen'];
            if (file_exists($rutaImg)) unlink($rutaImg);
        }

        // 2. Eliminar de la base de datos
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);

        // 3. Redirigir con el ancla #productos para que no se mueva de pestaña
        header("Location: /auth/configuracion.php?success=eliminado#productos");
        exit();

    } catch (PDOException $e) {
        header("Location: /auth/configuracion.php?error=" . urlencode($e->getMessage()) . "#productos");
        exit();
    }
}