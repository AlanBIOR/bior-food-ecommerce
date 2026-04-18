<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Términos y Condiciones | BIOR Food";
$pageDescription = "Lee los términos y condiciones de uso de BIOR Food. Al utilizar nuestra plataforma para tus pedidos de alitas en Apizaco, aceptas nuestras normas de servicio.";
$pageKeywords = "términos y condiciones, contrato de servicio, reglas bior food, condiciones de compra alitas, legal bior food";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "article";

// Ajustamos la ruta de los componentes ya que estamos dentro de la carpeta 'legales'
include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="legal-page dark-theme">
    <div class="container">
        <header class="legal-header">
            <h1>Términos y Condiciones</h1>
            <p>Última actualización: Abril 2026</p>
        </header>

        <article class="legal-content">
            <section>
                <h2>1. Aceptación de los Términos</h2>
                <p>Al acceder y utilizar el sitio web de <strong>BIOR Food & Grill</strong>, aceptas estar sujeto a estos términos y condiciones. Si no estás de acuerdo con alguna parte, te pedimos abstenerte de usar nuestros servicios.</p>
            </section>

            <section>
                <h2>2. Pedidos y Disponibilidad</h2>
                <p>Todos los pedidos están sujetos a disponibilidad de los ingredientes. Nos reservamos el derecho de cancelar o rechazar cualquier pedido en caso de falta de stock o situaciones fuera de nuestro control. El horario de servicio es de Martes a Domingo de 2:00 PM a 10:00 PM en Apizaco, Tlaxcala.</p>
            </section>

            <section>
                <h2>3. Precios y Pagos</h2>
                <p>Los precios mostrados en nuestro menú incluyen los impuestos aplicables. El método de pago principal es <strong>Pago contra entrega</strong> (efectivo). Nos reservamos el derecho de modificar los precios en cualquier momento sin previo aviso, aunque respetaremos el precio de los pedidos ya confirmados por WhatsApp.</p>
            </section>

            <section>
                <h2>4. Programa de Puntos BIOR</h2>
                <p>Los puntos acumulados son personales e intransferibles. Solo pueden ser canjeados en múltiplos de $10.00 MXN en futuras compras a través de nuestra plataforma. BIOR Food se reserva el derecho de modificar o cancelar el programa de lealtad en cualquier momento.</p>
            </section>
        </article>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>