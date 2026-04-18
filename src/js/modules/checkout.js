// src/js/modules/checkout.js

export const initCheckout = () => {
    const cart = JSON.parse(localStorage.getItem('bior_cart')) || [];
    const pointsCheckbox = document.getElementById('use-points');
    const subtotalDisplay = document.getElementById('subtotal-display');
    const finalTotalDisplay = document.getElementById('final-total-display');
    const discountRow = document.getElementById('discount-row');
    const pointsDiscountDisplay = document.getElementById('points-discount');
    const btnPlaceOrder = document.getElementById('btn-place-order');
    const itemsContainer = document.getElementById('checkout-items'); // Este es el div donde se pintan los productos
    const orderNotes = document.getElementById('order-notes');

    if (!subtotalDisplay) return;

    // Función para renderizar todo
    const renderCheckout = () => {
        // 1. PINTAR EL CARRITO PARA QUE SÍ SE VEA EL PEDIDO
        if (itemsContainer) {
            itemsContainer.innerHTML = '';
            cart.forEach(item => {
                itemsContainer.innerHTML += `
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px; padding-bottom:10px; border-bottom:1px dashed rgba(255,255,255,0.1);">
                        <div>
                            <strong style="color:var(--text-light-primary);">${item.nombre}</strong><br>
                            <small style="color:var(--text-light-muted);">x${item.quantity}</small>
                        </div>
                        <strong style="color:var(--color-primary);">$${(item.precio * item.quantity).toFixed(2)}</strong>
                    </div>
                `;
            });
        }

        let subtotal = cart.reduce((acc, item) => acc + (item.precio * item.quantity), 0);
        let totalFinal = subtotal;
        let puntosDisponibles = parseFloat(pointsCheckbox?.dataset.amount || 0);
        let descuento = 0;

        if (pointsCheckbox?.checked) {
            // LÓGICA DE MÚLTIPLOS DE 10
            // Usamos Math.floor para redondear hacia abajo.
            // Si el subtotal es 380, puntos es 25 -> puntosUtiles = Math.floor(25/10)*10 = 20
            // Si el subtotal es 15, puntos es 20 -> maxDescuento = 15, pero en múltiplos de 10 = Math.floor(15/10)*10 = 10
            
            let limiteDescuento = Math.min(subtotal, puntosDisponibles);
            descuento = Math.floor(limiteDescuento / 10) * 10;
            
            totalFinal = subtotal - descuento;
            
            if (discountRow) {
                discountRow.style.display = 'flex';
                pointsDiscountDisplay.innerText = `-$${descuento.toFixed(2)}`;
            }
        } else {
            if (discountRow) discountRow.style.display = 'none';
        }

        if (subtotalDisplay) subtotalDisplay.innerText = `$${subtotal.toFixed(2)}`;
        if (finalTotalDisplay) finalTotalDisplay.innerText = `$${totalFinal.toFixed(2)}`;
    };

    // Eventos
    pointsCheckbox?.addEventListener('change', renderCheckout);
    renderCheckout(); // Ejecutamos al cargar para pintar los productos de inmediato

    // Lógica de Pagar
    btnPlaceOrder?.addEventListener('click', async () => {
        if (cart.length === 0) {
            alert("Tu carrito está vacío.");
            window.location.href = "alitas.php";
            return;
        }

        btnPlaceOrder.disabled = true;
        btnPlaceOrder.innerHTML = `PROCESANDO...`;

        const subtotal = cart.reduce((acc, item) => acc + (item.precio * item.quantity), 0);
        const puntosDisponibles = parseFloat(pointsCheckbox?.dataset.amount || 0);
        const usarPuntos = pointsCheckbox?.checked;
        
        let descuento = 0;
        if (usarPuntos) {
            let limiteDescuento = Math.min(subtotal, puntosDisponibles);
            descuento = Math.floor(limiteDescuento / 10) * 10;
        }
        
        const totalFinal = subtotal - descuento;

        const orderData = {
            items: cart,
            total: totalFinal,
            usarPuntos: usarPuntos,
            puntosDescontados: descuento,
            notas: orderNotes?.value || ''
        };

        try {
            const response = await fetch('/src/handlers/confirmar_pedido.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderData)
            });

            const result = await response.json();
            
            if (result.status === 'success') {
                localStorage.removeItem('bior_cart');
                window.location.href = `orden_confirmada.php?id=${result.order_id}`;
            } else {
                alert("Error: " + result.message);
                btnPlaceOrder.disabled = false;
                btnPlaceOrder.innerText = "CONFIRMAR Y ENVIAR";
            }
        } catch (error) {
            console.error("Error en la orden:", error);
            alert("Hubo un fallo al conectar con el servidor.");
            btnPlaceOrder.disabled = false;
            btnPlaceOrder.innerText = "CONFIRMAR Y ENVIAR";
        }
    });
};