<?php
session_start();

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Sobre Nosotros | BIOR Food";
$pageDescription = "Conoce la historia detrás de las mejores alitas de Apizaco. Descubre cómo en BIOR Food perfeccionamos nuestra receta para llevar el auténtico sabor de casa hasta tu puerta.";
$pageKeywords = "historia bior food, sobre nosotros bior, alitas apizaco, emprendimiento tlaxcala, comida a domicilio apizaco, alitas a domicilio";
$pageImage = "/src/assets/seo-nosotros.jpg"; // Sube una foto de ti cocinando, de tu equipo o de las alitas aquí
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="nosotros-page dark-theme">
    <section class="nosotros-hero">
        <div class="container">
            <div class="hero-content">
                <h1>El auténtico sabor de <br><span>BIOR Food</span></h1>
                <p>Crujientes por fuera, jugosas por dentro y bañadas en salsas que no vas a olvidar.</p>
            </div>
        </div>
    </section>

    <section class="nosotros-historia">
        <div class="container">
            <div class="historia-grid">
                <div class="historia-text">
                    <h2>Nuestra <span>Historia</span></h2>
                    <p>Todo empezó con el antojo de encontrar unas alitas que realmente valieran la pena aquí en Apizaco. Cansados de probar lugares donde el pollo estaba seco o las salsas sabían a puro químico, decidimos meternos a la cocina y hacerlo nosotros mismos.</p>
                    <p>Fueron semanas de pruebas, quemando sartenes y ajustando recetas, hasta que logramos ese adobo perfecto con el toque de casa. Hoy, <strong>BIOR Food</strong> es el resultado de esa pasión: hacer las alitas que a nosotros nos encantaría pedir, preparadas con ingredientes de primera y enviadas directo a tu puerta para que disfrutes sin complicaciones.</p>
                </div>
                <div class="historia-image">
                    <div class="image-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                        </svg>
                        <span>El Sabor de Apizaco</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="nosotros-valores">
        <div class="container">
            <div class="valores-header">
                <h2>¿Por qué elegirnos?</h2>
            </div>
            <div class="valores-grid">
                <div class="valor-card">
                    <div class="valor-icon">🔥</div>
                    <h3>Salsas Caseras</h3>
                    <p>Nada de sabores artificiales. Nuestras salsas están hechas desde cero para garantizar un nivel de picor y sabor auténtico.</p>
                </div>
                <div class="valor-card">
                    <div class="valor-icon">🛵</div>
                    <h3>Llegan Calientes</h3>
                    <p>Sabemos que unas buenas alitas se comen calientes. Optimizamos nuestros envíos para que lleguen crujientes hasta tu casa.</p>
                </div>
                <div class="valor-card">
                    <div class="valor-icon">🍗</div>
                    <h3>Alitas de Verdad</h3>
                    <p>No escatimamos. Seleccionamos piezas de pollo de buen tamaño, frescas y jugosas, para que cada mordida valga la pena.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../src/components/footer.php'; ?>