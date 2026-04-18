<?php
// src/handlers/gestion_producto.php
session_start();
require_once '../config/database.php'; // Ajusta la ruta si es necesario

// 1. Seguridad: Solo admin puede procesar esto
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['producto_id'] ?? '';
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $p5 = intval($_POST['precio_5']);
    $p10 = intval($_POST['precio_10']);
    $p20 = intval($_POST['precio_20']);
    
    // Manejo de la Imagen
    $nombre_imagen = "";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $ruta_destino = "../../src/assets/"; // Donde guardas tus fotos de alitas
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_imagen = time() . "_" . $nombre . "." . $extension; // Nombre único
        
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino . $nombre_imagen);
    }

    try {
        if (!empty($id)) {
            // LÓGICA DE EDICIÓN (UPDATE)
            if (!empty($nombre_imagen)) {
                // Si subió imagen nueva, actualizamos todo
                $sql = "UPDATE productos SET nombre=?, descripcion=?, precio_5=?, precio_10=?, precio_20=?, imagen=? WHERE id=?";
                $params = [$nombre, $descripcion, $p5, $p10, $p20, $nombre_imagen, $id];
            } else {
                // Si no subió imagen, mantenemos la anterior
                $sql = "UPDATE productos SET nombre=?, descripcion=?, precio_5=?, precio_10=?, precio_20=? WHERE id=?";
                $params = [$nombre, $descripcion, $p5, $p10, $p20, $id];
            }
        } else {
            // LÓGICA DE NUEVO (INSERT)
            $sql = "INSERT INTO productos (nombre, descripcion, precio_5, precio_10, precio_20, imagen) VALUES (?, ?, ?, ?, ?, ?)";
            $params = [$nombre, $descripcion, $p5, $p10, $p20, $nombre_imagen];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // Éxito: Regresamos al panel con un mensaje (opcional)
        header("Location: ../../auth/configuracion.php?success=producto_eliminado#productos");
        exit();

    } catch (PDOException $e) {
        echo "Error en la base de datos: " . $e->getMessage();
    }
}