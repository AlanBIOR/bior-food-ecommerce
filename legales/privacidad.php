<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Aviso de Privacidad | BIOR Food";
$pageDescription = "En BIOR Food protegemos tus datos personales. Consulta cómo recolectamos y utilizamos tu información de manera segura y transparente.";
$pageKeywords = "privacidad bior food, protección de datos, aviso legal, seguridad de datos, alitas apizaco";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "article";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="legal-page dark-theme">
    <div class="container">
        <header class="legal-header">
            <h1>Aviso de Privacidad</h1>
            <p>Última actualización: Abril 2026</p>
        </header>

        <article class="legal-content">
            <section>
                <h2>1. Identidad y Domicilio</h2>
                <p><strong>BIOR Food & Grill</strong>, operando localmente en Apizaco, Tlaxcala, México, es responsable del uso y protección de tus datos personales. Tu privacidad y confianza son nuestra prioridad fundamental al usar nuestra plataforma.</p>
            </section>

            <section>
                <h2>2. Datos que Recabamos</h2>
                <p>Para brindarte el mejor servicio y procesar tus pedidos de alitas y snacks, solicitamos únicamente la información estrictamente necesaria: nombre completo, correo electrónico (para el registro), número de WhatsApp y tu contraseña de acceso cifrada.</p>
            </section>

            <section>
                <h2>3. Finalidad del Uso de Datos</h2>
                <p>Tus datos personales serán utilizados exclusivamente para los siguientes fines: procesar, preparar y entregar tus pedidos; contactarte por WhatsApp para confirmar tu orden o notificarte actualizaciones; crear tu historial de pedidos y gestionar tu saldo en el <strong>Programa de Puntos BIOR</strong>.</p>
            </section>

            <section>
                <h2>4. Protección y Seguridad</h2>
                <p>Nos comprometemos a no vender, alquilar, intercambiar ni compartir tu información personal con terceros bajo ninguna circunstancia. Toda la información se mantiene en una base de datos segura y es de uso exclusivo de la administración de BIOR Food.</p>
            </section>

            <section>
                <h2>5. Derechos ARCO y Eliminación de Cuenta</h2>
                <p>En todo momento tienes el derecho de Acceder, Rectificar, Cancelar u Oponerte al tratamiento de tus datos personales. Si deseas eliminar tu cuenta y todo tu historial de nuestra base de datos, puedes solicitarlo enviando un mensaje directo a nuestro número oficial de WhatsApp.</p>
            </section>
        </article>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>