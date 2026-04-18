// src/js/modules/notifications.js

export const initNotifications = () => {
    const toast = document.getElementById('notificationToast');
    
    // Si no hay alerta en pantalla, no hacemos nada
    if (!toast) return;

    console.log("🔔 Notificación detectada, programando auto-cierre...");

    const closeToast = () => {
        // Añadimos la clase de la animación de salida
        toast.classList.add('fade-out');
        
        // Esperamos a que termine la animación (0.5s) para borrarlo del HTML
        setTimeout(() => {
            toast.remove();
            // Limpiamos la URL (quita el ?success=1) para evitar bucles al refrescar
            const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
            window.history.replaceState({path: cleanUrl}, '', cleanUrl);
        }, 500);
    };

    // 1. Auto-cierre tras 5 segundos
    const autoCloseTimeout = setTimeout(closeToast, 5000);

    // 2. Cierre manual por clic en la "X"
    const closeBtn = toast.querySelector('.toast-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            clearTimeout(autoCloseTimeout); // Cancelamos el auto-cierre si el usuario lo cierra antes
            closeToast();
        });
    }
};