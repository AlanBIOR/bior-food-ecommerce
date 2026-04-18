<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Inicia sesión primero']);
    exit;
}

// Recibir el JSON del checkout (items, total, usarPuntos, puntosDescontados, etc.)
$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['items'])) {
    $user_id = $_SESSION['user_id'];
    
    // total: Dinero real que el usuario debe pagar (ya viene restado el cashback en JS)
    $total = $data['total']; 
    $productos_json = json_encode($data['items']);
    
    // Datos de puntos
    $usar_puntos = $data['usarPuntos'] ?? false;
    $puntos_descontados = $data['puntosDescontados'] ?? 0;
    
    // Agregamos el campo notas por si lo mandas desde el checkout
    $notas = $data['notas'] ?? '';

    try {
        $pdo->beginTransaction();

        // 1. "Borramos" (restamos) los puntos del saldo del usuario de inmediato
        // Esto es lo que evita que el cashback se duplique o se use en dos pedidos
        if ($usar_puntos && $puntos_descontados > 0) {
            $stmtPuntos = $pdo->prepare("UPDATE usuarios SET puntos = puntos - ? WHERE id = ?");
            $stmtPuntos->execute([$puntos_descontados, $user_id]);
        }

        // 2. Insertamos el pedido. 
        // IMPORTANTE: Si el total es 0, el cashback futuro será 0.
        $stmt = $pdo->prepare("INSERT INTO pedidos (user_id, productos, total, notas, estado) VALUES (?, ?, ?, ?, 'pendiente')");
        $stmt->execute([$user_id, $productos_json, $total, $notas]);
        $order_id = $pdo->lastInsertId();

        $pdo->commit();
        
        echo json_encode([
            'status' => 'success', 
            'order_id' => $order_id,
            'message' => 'Pedido generado correctamente'
        ]);

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}