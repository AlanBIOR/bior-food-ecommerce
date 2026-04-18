import { initUserDropdown } from './modules/dropdown.js';
import { initAdminTabs, initAdminModals } from './modules/admin.js';
import { initNotifications } from './modules/notifications.js'; 
import { initCart } from './modules/cart.js'; // 1. Importar
import { initSelection } from './modules/selection.js'; // 1. Importar
import { initCheckout } from './modules/checkout.js';
import { initMisPedidos } from './modules/mis_pedidos.js'; // 1. Importar

document.addEventListener('DOMContentLoaded', () => {
    // Inicialización de módulos
    initUserDropdown && initUserDropdown();
    initAdminTabs && initAdminTabs();
    initAdminModals && initAdminModals();
    initNotifications && initNotifications(); // 2. Ejecutar
    initCart && initCart(); // 3. Ejecutar
    initSelection && initSelection(); // 4. Ejecutar
    initCheckout && initCheckout(); // 5. Ejecutar
    initMisPedidos && initMisPedidos(); // 6. Ejecutar

});