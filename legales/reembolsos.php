<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Políticas de Reembolso | BIOR Food";
$pageDescription = "Nuestra prioridad es tu satisfacción. Conoce nuestras políticas de devolución y reembolsos para asegurar que tu experiencia con BIOR Food sea siempre excelente.";
$pageKeywords = "reembolsos bior food, devoluciones alitas, garantía de satisfacción, políticas de cancelación, apizaco comida";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "article";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="legal-page dark-theme">
    <div class="container">
        <header class="legal-header">
            <h1>Políticas de Reembolso</h1>
            <p>Última actualización: Abril 2026</p>
        </header>

        <article class="legal-content">
            <section>
                <h2>1. Cancelaciones por parte del Cliente</h2>
                <p>Como nuestros productos se preparan al momento para garantizar su frescura, <strong>solo se aceptan cancelaciones si el pedido se encuentra en estado "Pendiente"</strong>. Una vez que el pedido pasa a estado "Preparando", los ingredientes han sido mermados y no será posible cancelar la orden ni solicitar un reembolso.</p>
            </section>

            <section>
                <h2>2. Pedidos Incorrectos o Incompletos</h2>
                <p>Si recibes un producto diferente al que ordenaste o falta algún artículo en tu paquete, por favor repórtalo inmediatamente a nuestro WhatsApp enviando una fotografía del pedido recibido. Una vez verificado, te ofreceremos el envío del producto faltante sin costo adicional o la bonificación del valor del producto en <strong>Puntos BIOR</strong> para tu próxima compra.</p>
            </section>

            <section>
                <h2>3. Calidad de los Alimentos</h2>
                <p>En <strong>BIOR Food & Grill</strong> nos enorgullece nuestra calidad. Si consideras que tus alimentos llegaron en mal estado (ej. empaque dañado que afectó el producto), contáctanos el mismo día de la entrega. Analizaremos el caso y, de ser procedente, realizaremos el reemplazo del producto. No se aceptan reclamaciones de calidad en días posteriores a la compra.</p>
            </section>

            <section>
                <h2>4. Pedidos No Reclamados</h2>
                <p>Si nuestro repartidor llega al domicilio indicado y no hay respuesta después de 10 minutos y de haber intentado contactarte por WhatsApp/Llamada, el pedido será retornado a la sucursal. <strong>En estos casos no aplica ningún tipo de reembolso</strong>, ya que el producto fue preparado y el viaje realizado. El cliente podrá pasar a recogerlo a la sucursal ese mismo día.</p>
            </section>
        </article>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>