<footer class="main-footer dark-theme">
    <div class="container">
        <div class="footer-grid">
            
            <div class="footer-col brand-col">
                <a href="/index.php" class="logo">BIOR<span>Food</span></a>
                <p>Las mejores alitas y snacks de Apizaco, Tlaxcala. Sabor que te hace regresar.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="#" aria-label="Instagram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="https://wa.me/522414208768" aria-label="WhatsApp" target="_blank">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Navegación</h3>
                <ul>
                    <li><a href="/alitas/alitas.php">Menú de Alitas</a></li>
                    <li><a href="../alitas/nosotros.php">Sobre Nosotros</a></li>
                    <li><a href="../alitas/contacto.php">Contáctanos</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="/auth/mis_pedidos.php">Mis Pedidos</a></li>
                        <li><a href="/auth/perfil.php">Mi Perfil</a></li>
                    <?php else: ?>
                        <li><a href="/auth/login.php">Iniciar Sesión</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Legales</h3>
                <ul>
                    <li><a href="/legales/terminos.php">Términos y Condiciones</a></li>
                    <li><a href="/legales/privacidad.php">Aviso de Privacidad</a></li>
                    <li><a href="/legales/envios.php">Políticas de Entrega</a></li>
                    <li><a href="/legales/reembolsos.php">Políticas de Reembolso</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Contacto</h3>
                <ul class="contact-info">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Apizaco, Tlaxcala, México</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>+52 241 420 8768</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>Servicio sobre pedido (Entregas Quincenales)</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> BIOR Food & Grill. Todos los derechos reservados.</p>
            <p class="dev-credits">Desarrollado por <a href="#" target="_blank">BIOR Web Studio</a></p>
        </div>
    </div>
</footer>

<script type="module" src="/src/js/main.js"></script>
</body>
</html>