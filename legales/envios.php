<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Políticas de Entrega | BIOR Food";
$pageDescription = "Consulta nuestras zonas de cobertura, costos de envío y horarios de entrega en Apizaco. Todo lo que necesitas saber para recibir tus alitas calientes y a tiempo.";
$pageKeywords = "envíos bior food, entrega a domicilio apizaco, cobertura alitas, política de envíos, bior food grill";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "article"; // Usamos 'article' porque es una página de contenido informativo

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="legal-page dark-theme">
    <div class="container">
        <header class="legal-header">
            <h1>Políticas de Entrega</h1>
            <p>Última actualización: Abril 2026</p>
        </header>

        <article class="legal-content">
            <section>
                <h2>1. Zona de Cobertura</h2>
                <p>Actualmente, el servicio de entrega a domicilio de <strong>BIOR Food & Grill</strong> está limitado exclusivamente a la zona urbana de Apizaco, Tlaxcala y colonias colindantes. Si tu ubicación se encuentra fuera de esta área, te notificaremos por WhatsApp para acordar un punto medio o la recolección en sucursal.</p>
            </section>

            <section>
                <h2>2. Tiempos Estimados</h2>
                <p>El tiempo promedio de preparación y entrega es de <strong>35 a 50 minutos</strong> a partir de que tu pedido es confirmado (pasa a estado "Preparando"). Este tiempo puede variar dependiendo de la carga de trabajo, condiciones climáticas o tráfico. Siempre te mantendremos informado sobre el estatus de tu orden.</p>
            </section>

            <section>
                <h2>3. Costos de Envío</h2>
                <p>Las tarifas de entrega varían dependiendo de la distancia desde nuestro punto de preparación hasta tu domicilio. El costo exacto del envío te será confirmado directamente por WhatsApp una vez que envíes tu pedido a través de la plataforma.</p>
            </section>

            <section>
                <h2>4. Recepción del Pedido</h2>
                <p>El cliente es responsable de proporcionar una dirección exacta, referencias útiles y un número de WhatsApp activo. El repartidor esperará un máximo de 10 minutos en el domicilio indicado; si no hay respuesta, el pedido será regresado a sucursal y el cliente deberá pasar a recogerlo, sin derecho a reembolso del costo de envío.</p>
            </section>
        </article>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>