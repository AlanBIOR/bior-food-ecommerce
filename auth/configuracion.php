<?php
// auth/configuracion.php
session_start();
require_once '../src/config/database.php'; 

// 1. SEGURIDAD NIVEL ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /alitas/alitas.php");
    exit();
}

// 2. EXTRACCIÓN DE DATOS REALES
try {
    $productos = $pdo->query("SELECT * FROM productos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    
    $query_pedidos = "SELECT p.*, u.nombre as cliente, u.whatsapp 
                      FROM pedidos p 
                      JOIN usuarios u ON p.user_id = u.id 
                      ORDER BY p.fecha DESC";
    $pedidos = $pdo->query($query_pedidos)->fetchAll(PDO::FETCH_ASSOC);
    
    $usuarios = $pdo->query("SELECT id, nombre, email, whatsapp, puntos FROM usuarios WHERE rol != 'admin' ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);

    // NUEVO: Extraer configuración de fechas para la nueva pestaña
    $fecha_actual = "No configurada";
    $stmt_conf = $pdo->query("SELECT fecha_entrega, fecha_cierre FROM configuracion WHERE id = 1");
    $conf = $stmt_conf->fetch(PDO::FETCH_ASSOC);
    if ($conf) {
        $fecha_actual = $conf['fecha_entrega'] . " (Cierre: " . $conf['fecha_cierre'] . ")";
    }

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}

// --- VARIABLES DINÁMICAS PARA EL SEO PROFESIONAL ---
$pageTitle = "Admin Dashboard | BIOR Food";
$pageDescription = "Panel de control y administración para BIOR Food & Grill. Gestión de inventario, clientes, pedidos y configuración de preventas.";
$pageKeywords = "admin, dashboard, bior food, panel de control, sistema de gestión";
$pageImage = "/src/assets/seo-default.jpg"; 
$pageType = "website";

include '../src/components/head.php';
include '../src/components/nav.php';
?>

<main class="admin-page dark-theme">
    
    <?php if (isset($_GET['success'])): ?>
        <div class="toast-overlay" id="notificationToast">
            <div class="toast-content toast-success">
                <div class="toast-icon">✓</div>
                <div class="toast-body">
                    <p>
                        <?php 
                            if($_GET['success'] == 'estado_actualizado') echo "¡Estado del pedido actualizado!";
                            else if($_GET['success'] == 'pedido_eliminado') echo "Pedido eliminado correctamente.";
                            else if($_GET['success'] == 'fechas_actualizadas') echo "Fechas actualizadas en el menú principal.";
                            else echo "¡Operación realizada con éxito!";
                        ?>
                    </p>
                </div>
                <button class="toast-close">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <div class="admin-header-banner">
        <div class="container">
            <h1>Panel de Administración</h1>
            <p>Gestiona productos, precios y pedidos de <span>BIOR Food & Grill</span></p>
        </div>
    </div>

    <div class="admin-grid container">
        <aside class="admin-sidebar">
            <nav class="admin-nav-menu">
                <button class="nav-item active" data-target="productos">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Productos
                </button>
                <button class="nav-item" data-target="pedidos">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Pedidos
                </button>
                <button class="nav-item" data-target="usuarios">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"/></svg>
                    Clientes
                </button>
                <button class="nav-item" data-target="configuracion">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    Configuración
                </button>
            </nav>
        </aside>

        <section class="admin-main">
            <div class="admin-section active" id="productos">
                <div class="section-header">
                    <h2>Gestión de Inventario</h2>
                    <button type="button" class="btn-primary btn-sm">+ Nuevo Producto</button>
                </div>
                <div class="admin-card">
                    <div class="table-responsive-wrapper">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Nombre</th>
                                    <th>Precios (5/10/20)</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $p): ?>
                                <tr data-id="<?= $p['id']; ?>" data-p5="<?= $p['precio_5']; ?>" data-p10="<?= $p['precio_10']; ?>" data-p20="<?= $p['precio_20']; ?>">
                                    <td data-label="Imagen">
                                        <img src="../src/assets/<?= htmlspecialchars($p['imagen']); ?>" width="50" style="border-radius:5px;">
                                    </td>
                                    <td data-label="Nombre">
                                        <strong><?= htmlspecialchars($p['nombre']); ?></strong><br>
                                        <small><?= htmlspecialchars($p['descripcion']); ?></small>
                                    </td>
                                    <td data-label="Precios">
                                        $<?= $p['precio_5']; ?> / $<?= $p['precio_10']; ?> / $<?= $p['precio_20']; ?>
                                    </td>
                                    <td data-label="Acciones">
                                        <div class="table-actions">
                                            <button type="button" class="btn-icon edit">✎</button>
                                            <button type="button" class="btn-icon delete">🗑</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="admin-section" id="pedidos" style="display: none;">
                <div class="section-header">
                    <h2>Órdenes Recientes</h2>
                </div>
                <div class="admin-card">
                    <div class="table-responsive-wrapper">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Pedido</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $ped): 
                                    $items = json_decode($ped['productos'], true);
                                ?>
                                <tr>
                                    <td data-label="ID Pedido">#<?= $ped['id']; ?></td>
                                    <td data-label="Cliente">
                                        <strong><?= htmlspecialchars($ped['cliente']); ?></strong><br>
                                        <small style="color:#25D366">WA: <?= $ped['whatsapp']; ?></small>
                                    </td>
                                    <td data-label="Productos">
                                        <ul style="list-style:none; padding:0; margin:0; font-size:0.85rem; color:#ccc;">
                                            <?php foreach ($items as $item): ?>
                                                <li>• <?= $item['nombre']; ?> <span style="color:var(--color-primary)">(x<?= $item['quantity']; ?>)</span></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td data-label="Total">
                                        <strong>$<?= number_format($ped['total'], 2); ?></strong>
                                    </td>
                                    <td data-label="Estado">
                                        <span class="status-badge <?= $ped['estado']; ?>"><?= strtoupper($ped['estado']); ?></span>
                                    </td>
                                    <td data-label="Acciones">
                                        <div class="table-actions">
                                            <a href="https://wa.me/52<?= $ped['whatsapp']; ?>" target="_blank" class="btn-icon">📱</a>
                                            <button class="btn-icon edit-status" data-id="<?= $ped['id']; ?>">⚙️</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="admin-section" id="usuarios" style="display: none;">
                <div class="section-header">
                    <h2>Base de Datos de Clientes</h2>
                </div>
                <div class="admin-card">
                    <div class="table-responsive-wrapper">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>WhatsApp</th>
                                    <th>Puntos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($usuarios)): ?>
                                    <?php foreach ($usuarios as $user): ?>
                                    <tr>
                                        <td data-label="Nombre">
                                            <strong><?= htmlspecialchars($user['nombre']); ?></strong><br>
                                            <small style="color: #888;"><?= htmlspecialchars($user['email']); ?></small>
                                        </td>
                                        <td data-label="Contacto">
                                            <a href="https://wa.me/52<?= $user['whatsapp']; ?>" target="_blank" style="color: #25D366; text-decoration: none; font-weight: bold;">
                                                <?= $user['whatsapp']; ?> 📱
                                            </a>
                                        </td>
                                        <td data-label="Saldo Disp." style="color: var(--color-primary); font-weight: bold;">
                                            $<?= number_format($user['puntos'], 2); ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" style="text-align:center; padding:40px;">No hay clientes registrados aún.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="admin-section" id="configuracion" style="display: none;">
                <div class="section-header">
                    <h2>Configuración de Preventas</h2>
                </div>
                
                <div class="admin-card config-preventas-card">
                    
                    <div class="current-status-box">
                        <small>Fechas mostradas en el menú actualmente:</small>
                        <p><?= htmlspecialchars($fecha_actual) ?></p>
                    </div>

                    <form action="../src/handlers/actualizar_fechas.php" method="POST" class="admin-form">
                        <div class="input-group">
                            <label>Selecciona el próximo día de entrega (Viernes):</label>
                            
                            <input type="date" name="fecha_entrega" required>
                            
                            <span class="help-text">
                                *El sistema calculará automáticamente que el cierre de pedidos es 1 día antes a las 22:00 hrs.
                            </span>
                        </div>
                        
                        <button type="submit" class="btn-primary btn-submit-config">
                            Actualizar Menú Principal
                        </button>
                    </form>
                </div>
            </div>

        </section>
    </div>
</main>

<div class="modal-overlay" id="modalProducto">
    <div class="modal-content admin-modal">
        <div class="modal-header">
            <h2 id="modalTitle">Nuevo Producto</h2>
            <button type="button" class="close-modal">&times;</button>
        </div>
        <form action="../src/handlers/gestion_producto.php" method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="producto_id" id="prod_id">
            <div class="form-grid">
                <div class="input-group">
                    <label>Nombre del Sabor</label>
                    <input type="text" name="nombre" id="prod_nombre" required>
                </div>
                <div class="input-group">
                    <label>Descripción Corta</label>
                    <input type="text" name="descripcion" id="prod_desc" required>
                </div>
                <div class="input-group price-input">
                    <label>Precio 5 pzs</label>
                    <input type="number" name="precio_5" id="prod_p5" required>
                </div>
                <div class="input-group price-input">
                    <label>Precio 10 pzs</label>
                    <input type="number" name="precio_10" id="prod_p10" required>
                </div>
                <div class="input-group price-input">
                    <label>Precio 20 pzs</label>
                    <input type="number" name="precio_20" id="prod_p20" required>
                </div>
                <div class="input-group">
                    <label>Imagen del Producto</label>
                    <input type="file" name="imagen" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 20px;">Guardar Cambios</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalGestionPedido">
    <div class="modal-content admin-modal modal-sm">
        <div class="modal-header">
            <h2>Pedido #<span id="display-id-pedido"></span></h2>
            <button type="button" class="close-modal">&times;</button>
        </div>
        
        <form id="formGestionPedido" class="admin-form">
            <input type="hidden" id="gestion-id-pedido">
            
            <div class="input-group">
                <label>Estatus de la orden</label>
                <select id="gestion-estado-pedido" class="admin-input">
                    <option value="pendiente">⏳ Pendiente</option>
                    <option value="preparando">👨‍🍳 Preparando</option>
                    <option value="entregado">✅ Entregado</option>
                    <option value="cancelado">❌ Cancelado</option>
                </select>
            </div>

            <div class="admin-form-actions"> 
                <button type="submit" class="btn-primary">Actualizar</button>
                <button type="button" id="btn-eliminar-pedido" class="btn-delete-alt">
                    🗑️
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../src/components/footer.php'; ?>