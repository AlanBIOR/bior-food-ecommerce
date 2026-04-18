<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Sobre Nosotros | BIOR Food";
$pageDescription = "Conoce la historia detrás de las mejores alitas de Apizaco. Descubre cómo en BIOR Food perfeccionamos nuestra receta para llevar el auténtico sabor de casa hasta tu puerta.";
$pageKeywords = "historia bior food, sobre nosotros bior, alitas apizaco, emprendimiento tlaxcala, comida a domicilio apizaco, alitas a domicilio";
$pageImage = "/src/assets/seo-nosotros.jpg"; 
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="contacto-page dark-theme">
    <header class="contacto-header">
        <div class="container">
            <h1>Ponte en <span>Contacto</span></h1>
            <p>¿Tienes dudas sobre tu pedido, sugerencias o quieres cotizar para un evento? Escríbenos, estamos para servirte.</p>
        </div>
    </header>

    <div class="container">
        <div class="contacto-grid">
            <aside class="contacto-info">
                <div class="info-card">
                    <div class="icon-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <div>
                        <h3>WhatsApp / Teléfono</h3>
                        <p><a href="https://wa.me/522414208768" target="_blank">+52 241 420 8768</a></p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <div>
                        <h3>Ubicación</h3>
                        <p>Apizaco, Tlaxcala, México.<br><small>Solo servicio a domicilio y recolección.</small></p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div>
                        <h3>Esquema de Trabajo</h3>
                        <p>Trabajamos <strong>sobre pedido</strong> cada 15 días (Viernes).<br><small>Revisa nuestro menú para conocer la próxima fecha de entrega.</small></p>
                    </div>
                </div>
            </aside>

            <section class="contacto-form-section">
                <div class="form-container">
                    <h2>Envíanos un mensaje</h2>
                    <form action="#" method="POST" class="bior-form">
                        <div class="input-group">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                        </div>
                        
                        <div class="input-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
                        </div>

                        <div class="input-group">
                            <label for="mensaje">Tu mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="5" placeholder="¿En qué te podemos ayudar?" required></textarea>
                        </div>

                        <button type="submit" class="btn-primary w-100">
                            Enviar Mensaje 
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:8px; vertical-align: middle;"><line x1="22" y1="2" x2="11" y2="13"></line><polyline points="22 2 15 22 11 13 2 9 22 2"></polyline></svg>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>

<?php include '../src/components/footer.php'; ?>