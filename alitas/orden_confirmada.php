<?php
session_start();
require_once '../src/config/database.php';

// Validamos que venga un ID de pedido
if (!isset($_GET['id'])) {
    header("Location: alitas.php");
    exit();
}

$order_id = $_GET['id'];

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "¡Pedido Confirmado! | BIOR Food";
$pageDescription = "¡Gracias por tu compra! Tu pedido en BIOR Food ha sido recibido con éxito. Estamos preparando todo para que disfrutes del mejor sazón de Apizaco.";
$pageKeywords = "pedido confirmado, bior food, gracias por tu compra, alitas apizaco, pedido exitoso";
$pageImage = "/src/assets/seo-success.jpg"; // Una imagen de agradecimiento o de las alitas listas
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="confirmation-page dark-theme">
    <div class="container">
        <div class="confirmation-card card-body text-center">
            <div class="success-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#4cd964" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            
            <h1>¡Orden Recibida!</h1>
            <p class="order-number">Pedido <strong>#<?php echo htmlspecialchars($order_id); ?></strong></p>
            
            <div class="next-steps">
                <p>Estamos preparando tus alitas con el sazón de <strong>BIOR Food</strong>.</p>
                <p>Te contactaremos por WhatsApp si necesitamos confirmar algún detalle de tu dirección en Apizaco.</p>
            </div>

            <div class="action-buttons">
                <a href="/auth/perfil.php" class="btn-primary">Ver mis puntos</a>
                <a href="/index.php" class="btn-outline">Volver al inicio</a>
            </div>
        </div>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>