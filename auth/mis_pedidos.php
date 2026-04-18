<?php
session_start();
require_once '../src/config/database.php';

// Redirigir si no está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: /auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Traer solo los pedidos de este usuario
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE user_id = ? ORDER BY fecha DESC");
    $stmt->execute([$user_id]);
    $mis_pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Mis Pedidos | BIOR Food";
$pageDescription = "Revisa el historial de tus órdenes en BIOR Food, consulta el estado de tus pedidos actuales y verifica tus puntos acumulados.";
$pageKeywords = "mis pedidos bior, historial de órdenes, estado de pedido alitas, bior food grill apizaco";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="mis-pedidos-page dark-theme">
    <div class="container">
        <header class="page-header">
            <h1>Historial de Mis Pedidos</h1>
            <p>Aquí puedes ver el estado de tus órdenes en tiempo real.</p>
        </header>

        <?php if (empty($mis_pedidos)): ?>
            <div class="empty-state-card">
                <p>Aún no has realizado ningún pedido con nosotros.</p>
                <a href="/alitas/alitas.php" class="btn-primary">Ir al Menú</a>
            </div>
        <?php else: ?>
            <div class="pedidos-list">
                <?php foreach ($mis_pedidos as $ped): 
                    $items = json_decode($ped['productos'], true);
                ?>
                <article class="pedido-card">
                    <div class="pedido-header">
                        <h3><span>Pedido</span> #<?= $ped['id'] ?></h3>
                        <span class="status-badge <?= $ped['estado'] ?>"><?= strtoupper($ped['estado']) ?></span>
                    </div>
                    
                    <ul class="pedido-items">
                        <?php foreach ($items as $item): ?>
                            <li>
                                <span class="item-name"><?= htmlspecialchars($item['nombre']) ?></span>
                                <span class="item-qty">x<?= $item['quantity'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="pedido-footer">
                        <div class="pedido-total">
                            <span>Total</span>
                            <strong>$<?= number_format($ped['total'], 2) ?></strong>
                        </div>
                        
                        <div class="pedido-actions">
                            <?php if($ped['estado'] === 'pendiente'): ?>
                                <button class="btn-cancelar-pedido" data-id="<?= $ped['id'] ?>">Cancelar Pedido</button>
                                
                            <?php elseif($ped['estado'] === 'preparando'): ?>
                                <div class="status-message">
                                    <span class="main-status preparando">👨‍🍳 En preparación</span>
                                    <small>Tus alimentos ya se están cocinando.</small>
                                </div>

                            <?php elseif($ped['estado'] === 'entregado'): ?>
                                <div class="status-message">
                                    <span class="main-status entregado">✅ Entregado</span>
                                </div>

                            <?php elseif($ped['estado'] === 'cancelado'): ?>
                                <div class="status-message">
                                    <span class="main-status cancelado">❌ Cancelado</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>