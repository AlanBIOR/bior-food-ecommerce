<?php
session_start();
require_once '../src/config/database.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: /auth/login.php"); 
    exit(); 
}

// Traer puntos actualizados y datos del usuario
$stmt = $pdo->prepare("SELECT puntos, whatsapp, nombre FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$puntos_disponibles = $user['puntos'] ?? 0;
$user_whatsapp = $user['whatsapp'] ?? '';

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Finalizar Pedido | BIOR Food";
$pageDescription = "Completa tu pedido en BIOR Food de forma rápida y segura. Usa tus puntos acumulados y prepárate para disfrutar de las mejores alitas hasta tu puerta.";
$pageKeywords = "checkout bior food, finalizar pedido, usar puntos bior, comprar alitas apizaco, carrito de compras";
$pageImage = "/src/assets/seo-checkout.jpg"; // Puedes repetir la imagen general aquí si quieres
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php'; 
?>

<main class="checkout-page dark-theme">
    <div class="container">
        <header class="checkout-header">
            <h1>Finalizar Pedido</h1>
        </header>

        <div class="checkout-grid">
            <div class="checkout-main">
                
                <section class="checkout-card order-summary">
                    <div class="card-header">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/></svg>
                        <h3>Resumen de tu Orden</h3>
                    </div>
                    <div id="checkout-items" class="items-list">
                    </div>
                </section>

                <section class="checkout-card delivery-details">
                    <div class="card-header">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <h3>Detalles de Entrega</h3>
                    </div>
                    <div class="card-body">
                        <div class="input-group">
                            <label>Enviar a:</label>
                            <input type="text" value="<?= htmlspecialchars($user['nombre']) ?>" readonly class="input-readonly">
                        </div>
                        <div class="input-group">
                            <label>WhatsApp de contacto:</label>
                            <input type="text" value="<?= htmlspecialchars($user_whatsapp) ?>" readonly class="input-readonly">
                        </div>
                        <div class="input-group">
                            <label>Instrucciones adicionales (opcional):</label>
                            <textarea id="order-notes" placeholder="Ej. Tocar el timbre fuerte, traer cambio de $200, etc." rows="2"></textarea>
                        </div>
                    </div>
                </section>

                <section class="checkout-card points-section">
                    <div class="puntos-redemption">
                        <label class="checkbox-container">
                            <input type="checkbox" id="use-points" data-amount="<?= $puntos_disponibles ?>">
                            <div class="points-content">
                                <span class="points-title">¿Usar tus puntos BIOR?</span>
                                <span class="points-subtitle">Tienes $<?= number_format($puntos_disponibles, 2) ?> disponibles. <small style="color:var(--color-primary);">(Se usan en múltiplos de $10)</small></span>
                            </div>
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </section>
            </div>

            <aside class="checkout-sidebar">
                <div class="payment-card sticky-card">
                    <h3>Total de la Compra</h3>
                    
                    <div class="price-breakdown">
                        <div class="total-line">
                            <span>Subtotal</span>
                            <span id="subtotal-display">$0.00</span>
                        </div>
                        <div class="total-line discount" id="discount-row" style="display:none;">
                            <span>Descuento Puntos</span>
                            <span id="points-discount">-$0.00</span>
                        </div>
                        
                        <div class="total-line final" style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                            <span>Total Final</span>
                            <span id="final-total-display">$0.00</span>
                        </div>
                    </div>

                    <div class="payment-info">
                        <p><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Pago contra entrega</p>
                    </div>

                    <button id="btn-place-order" class="btn-primary w-100 btn-order-final">
                        <span>CONFIRMAR Y ENVIAR</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polyline points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                    
                    <p class="safe-checkout">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#4cd964" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Pedido seguro por WhatsApp
                    </p>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>