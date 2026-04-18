<?php
// src/handlers/actualizar_estado_pedido.php
session_start();
require_once '../config/database.php';

// 1. Seguridad: Solo admin puede entrar
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    die(json_encode(['status' => 'error', 'message' => 'Acceso denegado']));
}

$pedido_id = $_POST['id'];
$nuevo_estado = $_POST['estado']; // 'pendiente', 'preparando', 'entregado'
$cashback_rate = 0.02; // Definimos el 2% de recompensa
$puntos_ganados = 0;

try {
    $pdo->beginTransaction();

    // 2. Obtener datos del pedido antes de actualizar
    $stmt = $pdo->prepare("SELECT user_id, total, estado FROM pedidos WHERE id = ?");
    $stmt->execute([$pedido_id]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        throw new Exception("El pedido no existe.");
    }

    // 3. Lógica de Puntos: Solo si cambia a 'entregado' y no lo estaba antes
    if ($nuevo_estado === 'entregado' && $pedido['estado'] !== 'entregado') {
        $puntos_ganados = $pedido['total'] * $cashback_rate;
        
        // Sumar puntos al balance del usuario
        $updatePuntos = $pdo->prepare("UPDATE usuarios SET puntos = puntos + ? WHERE id = ?");
        $updatePuntos->execute([$puntos_ganados, $pedido['user_id']]);
    }

    // 4. Actualizar el estado del pedido en la tabla
    $updatePedido = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $updatePedido->execute([$nuevo_estado, $pedido_id]);

    $pdo->commit();

    // 5. Redirección con el Ancla #pedidos para que no te regrese a la pestaña de productos
    header("Location: ../../auth/configuracion.php?success=estado_actualizado#pedidos");
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // En caso de error, regresamos con el mensaje
    header("Location: ../../auth/configuracion.php?error=" . urlencode($e->getMessage()) . "#pedidos");
    exit();
}