<?php 
    session_start();
    require_once '../src/config/database.php'; 

    // 1. Lógica de Usuario (Híbrida)
    $is_logged = isset($_SESSION['user_id']);
    $puntos_actuales = 0;

    if ($is_logged) {
        $stmt = $pdo->prepare("SELECT puntos FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
        
        $puntos_actuales = $user_data['puntos'] ?? 0;
        $_SESSION['puntos'] = $puntos_actuales;
    }

    // 2. Carga de Productos
    try {
        $query = "SELECT * FROM productos ORDER BY id DESC";
        $stmt = $pdo->query($query);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $productos = []; 
    }

    $fecha_entrega = "Próximamente";
    $fecha_cierre = "Avisaremos pronto";

    try {
        $stmt_conf = $pdo->query("SELECT fecha_entrega, fecha_cierre FROM configuracion WHERE id = 1");
        $conf_data = $stmt_conf->fetch(PDO::FETCH_ASSOC);
        if ($conf_data) {
            $fecha_entrega = $conf_data['fecha_entrega'];
            $fecha_cierre = $conf_data['fecha_cierre'];
        }
    } catch (PDOException $e) {
        // Si la tabla no existe aún, usa los valores por defecto
    }

    // --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
    $pageTitle = "Menú de Alitas | BIOR Food";
    $pageDescription = "Explora nuestro menú de alitas en Apizaco. Elige entre Habanero Power, BBQ Clásica y más. ¡Haz tu pedido ahora y acumula puntos BIOR!";
    $pageKeywords = "menú alitas, alitas apizaco, comprar alitas, bior food grill, comida a domicilio tlaxcala, alitas habanero";
    $pageImage = "/src/assets/seo-menu.jpg"; 
    $pageType = "website";

    include '../src/components/head.php'; 
?>

<body class="menu-page dark-theme">
    
    <?php include '../src/components/nav.php'; ?>

    <div class="menu-action-bar">
        <div class="menu-stats">
            
            <div class="user-points">
                <?php if ($is_logged): ?>
                    Puntos: <span>$<?= number_format($puntos_actuales, 2) ?></span>
                <?php else: ?>
                    <a href="/auth/registro.php" style="color: var(--text-light-muted); text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                        Únete y gana <span>Puntos</span>
                    </a>
                <?php endif; ?>
            </div>

            <button class="btn-view-order">
                <span class="order-text">Ver Pedido</span>
                <span class="badge">0</span>
            </button>
            
        </div>
    </div>

    <div class="container delivery-banner-container">
        <div class="delivery-banner">
            
            <div class="banner-content">
                <span class="banner-icon">🔥</span>
                <div class="banner-text">
                    <h3 class="banner-title">
                        Próxima Entrega: <?= htmlspecialchars($fecha_entrega) ?>
                    </h3>
                    <p class="banner-subtitle">
                        Levanta tu pedido ahora. Cierre de pedidos: <?= htmlspecialchars($fecha_cierre) ?>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <main class="menu-grid container">
        <?php if (count($productos) > 0): ?>
            <?php foreach ($productos as $prod): ?>
                <article class="food-card">
                    <div class="food-img" style="background-image: url('../src/assets/<?php echo htmlspecialchars($prod['imagen']); ?>')"></div>
                    
                    <div class="food-info">
                        <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($prod['descripcion']); ?></p>
                        
                        <div class="package-selector">
                            <?php 
                            $precios = [
                                '5' => $prod['precio_5'],
                                '10' => $prod['precio_10'],
                                '20' => $prod['precio_20']
                            ];
                            foreach ($precios as $qty => $price): 
                            ?>
                            <label class="pkg-radio">
                                <input type="radio" name="prod-<?= $prod['id']; ?>-size" value="<?= $qty; ?>" <?= $qty == '5' ? 'checked' : ''; ?>>
                                <div class="pkg-content">
                                    <span class="qty"><?= $qty; ?> pzs</span>
                                    <span class="price">$<?= number_format($price, 2); ?></span>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($is_logged): ?>
                            <button class="btn-add" data-id="<?= $prod['id']; ?>">Agregar al Pedido</button>
                        <?php else: ?>
                            <button class="btn-add" onclick="window.location.href='/auth/login.php'">Inicia Sesión para Pedir</button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: white; grid-column: 1/-1; text-align: center; padding: 100px 0;">
                Estamos actualizando el sazón... Vuelve pronto. 🍗
            </p>
        <?php endif; ?>
    </main>

    <div class="modal-overlay" id="modalCarrito">
        <div class="modal-content cart-modal">
            <div class="modal-header">
                <h2>Tu Pedido</h2>
                <button class="close-modal">&times;</button>
            </div>
            
            <div id="cart-items-container"></div>

            <div class="cart-total">
                <span>Total a pagar:</span>
                <span id="cart-total-amount">$0.00</span>
            </div>

            <button class="btn-primary w-100" id="btn-go-to-checkout">Confirmar Pedido</button>
        </div>
    </div>

    <?php include '../src/components/footer.php'; ?>
</body>