<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fecha_entrega'])) {
    $fecha_raw = $_POST['fecha_entrega']; // Ej: "2026-04-24"
    
    // Convertimos a tiempo (timestamps)
    $ts_entrega = strtotime($fecha_raw);
    $ts_cierre = strtotime('-1 day', $ts_entrega); // Restamos 1 día exacto
    
    // Arrays para traducir al español sin depender de la configuración del servidor
    $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    
    // Armamos los textos finales
    // Ej: "Viernes 24 de Abril"
    $str_entrega = $dias[date('w', $ts_entrega)] . ' ' . date('d', $ts_entrega) . ' de ' . $meses[date('n', $ts_entrega) - 1];
    
    // Ej: "Jueves a las 22:00 hrs" (Puedes agregar el número del día si quieres: $dias[...] . ' ' . date('d', ...) . ' a las...')
    $str_cierre = $dias[date('w', $ts_cierre)] . ' a las 22:00 hrs';
    
    try {
        // Actualizamos la tabla de configuración que creamos en el paso anterior
        $stmt = $pdo->prepare("UPDATE configuracion SET fecha_entrega = ?, fecha_cierre = ? WHERE id = 1");
        $stmt->execute([$str_entrega, $str_cierre]);
        
        // Redirigimos de vuelta con mensaje de éxito
        header("Location: ../../configuracion.php?success=1");
        exit;
    } catch (PDOException $e) {
        header("Location: ../../configuracion.php?error=1");
        exit;
    }
}
?>