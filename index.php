<?php 
    // --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL DE LA HOME ---
    $pageTitle = "BIOR Food | Elige tu sabor: Alitas & Birria";
    $pageDescription = "Disfruta de la mejor experiencia gastronómica en Apizaco. Elige entre nuestras Alitas de precisión con salsas originales o nuestra Birria tradicional. ¡Sabor que supera tus expectativas!";
    $pageKeywords = "bior food, alitas apizaco, birria apizaco, comida a domicilio tlaxcala, alitas y birria, restaurante apizaco, pedir comida online";
    $pageImage = "/src/assets/seo-home.jpg"; // Te sugiero una imagen donde salgan ambos productos
    $pageType = "website";
    
    // Solo incluimos el HEAD (que tiene el enlace al CSS y ahora todo el SEO)
    include './src/components/head.php'; 
?>

<body class="selection-screen">
    <main class="split-container">
        <section class="choice alitas" data-url="/alitas/alitas.php">
            <div class="content">
                <h2>Alitas</h2>
                <p>Sabor diseñado con precisión</p>
                <a href="./alitas/alitas.php" class="btn">Ver Menú</a>
            </div>
        </section>

        <section class="choice birria" data-url="#">
            <div class="content">
                <h2>Birria</h2>
                <p>Tradición y Tecnología</p>
                <a href="./birria/birria.php" class="btn">Próximamente</a>
            </div>
        </section>
        
        <div class="paper-divider"></div>
    </main>

    <?php include './src/components/footer.php'; ?>
</body>
</html>