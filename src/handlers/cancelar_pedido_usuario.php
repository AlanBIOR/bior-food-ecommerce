<?php
// src/handlers/cancelar_pedido_usuario.php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// 1. Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit();
}

$user_id = $_SESSION['user_id'];
$pedido_id = $_POST['id'] ?? null;

if (!$pedido_id) {
    echo json_encode(['status' => 'error', 'message' => 'ID de pedido no proporcionado']);
    exit();
}

try {
    // 2. Validar que el pedido pertenezca al usuario y esté en estado "pendiente"
    $stmt = $pdo->prepare("SELECT estado FROM pedidos WHERE id = ? AND user_id = ?");
    $stmt->execute([$pedido_id, $user_id]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pedido) {
        echo json_encode(['status' => 'error', 'message' => 'Pedido no encontrado o no te pertenece.']);
        exit();
    }

    if ($pedido['estado'] !== 'pendiente') {
        echo json_encode(['status' => 'error', 'message' => 'El pedido ya está en preparación y no puede ser cancelado.']);
        exit();
    }

    // 3. Actualizar el estado a cancelado
    $updateStmt = $pdo->prepare("UPDATE pedidos SET estado = 'cancelado' WHERE id = ?");
    $updateStmt->execute([$pedido_id]);

    echo json_encode(['status' => 'success', 'message' => 'Pedido cancelado correctamente']);

} catch (PDOException $e) {
    // AQUÍ ES LA MAGIA: Ahora te mostrará el error exacto de tu base de datos
    echo json_encode(['status' => 'error', 'message' => 'Error SQL: ' . $e->getMessage()]);
}