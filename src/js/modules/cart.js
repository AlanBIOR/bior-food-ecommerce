// src/js/modules/cart.js

export const initCart = () => {
    // 1. Estado del Carrito
    let cart = JSON.parse(localStorage.getItem('bior_cart')) || [];
    
    // 2. Elementos del DOM
    const modalOverlay = document.getElementById('modalCarrito');
    const btnVerPedido = document.querySelector('.btn-view-order');
    const btnClose = document.querySelector('.close-modal');
    const cartContainer = document.getElementById('cart-items-container');
    const totalDisplay = document.getElementById('cart-total-amount');
    // Coincidimos el ID con tu HTML actualizado
    const btnConfirm = document.getElementById('btn-go-to-checkout');

    // 3. Sincronización y UI
    const updateUI = () => {
        const totalItems = cart.reduce((acc, item) => acc + item.quantity, 0);
        document.querySelectorAll('.badge').forEach(b => b.innerText = totalItems);
        localStorage.setItem('bior_cart', JSON.stringify(cart));
    };

    const renderCart = () => {
        if (!cartContainer) return;
        
        cartContainer.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div style="text-align:center; padding:40px; color:rgba(255,255,255,0.3);">
                    <p style="font-size: 3rem; margin-bottom:10px;">🍗</p>
                    <p>Tu carrito está vacío.<br>¡Agrega unas alitas!</p>
                </div>`;
        } else {
            cart.forEach(item => {
                total += item.precio * item.quantity;
                cartContainer.innerHTML += `
                    <div class="cart-item">
                        <div class="item-info">
                            <strong>${item.nombre}</strong>
                            <span>${item.quantity} x $${item.precio.toFixed(2)}</span>
                        </div>
                        <div class="item-actions">
                            <button class="btn-remove" data-id="${item.id}">🗑</button>
                        </div>
                    </div>
                `;
            });
        }
        if (totalDisplay) totalDisplay.innerText = `$${total.toFixed(2)}`;
    };

    // 4. Lógica de Apertura y Cierre (Side Drawer)
    const openCart = () => {
        renderCart();
        modalOverlay.style.display = 'block';
        setTimeout(() => {
            modalOverlay.classList.add('active');
        }, 10);
    };

    const closeCart = () => {
        modalOverlay.classList.remove('active');
        setTimeout(() => {
            modalOverlay.style.display = 'none';
        }, 400); 
    };

    // Eventos de Apertura/Cierre
    btnVerPedido?.addEventListener('click', openCart);
    btnClose?.addEventListener('click', closeCart);
    modalOverlay?.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeCart();
    });

    // 5. Manejo de Clics (Delegación de eventos)
    document.addEventListener('click', (e) => {
        // A) AGREGAR AL CARRITO
        if (e.target.classList.contains('btn-add')) {
            const card = e.target.closest('.food-card');
            const baseId = e.target.getAttribute('data-id');
            const nombre = card.querySelector('h3').innerText;
            
            const selectedRadio = card.querySelector('input[type="radio"]:checked');
            const quantityPzs = selectedRadio.value;
            const precioText = selectedRadio.closest('.pkg-radio').querySelector('.price').innerText;
            const precio = parseFloat(precioText.replace('$', ''));

            const product = {
                id: `${baseId}-${quantityPzs}`,
                nombre: `${nombre} (${quantityPzs} pzs)`,
                precio: precio,
                quantity: 1
            };

            const existingIndex = cart.findIndex(item => item.id === product.id);
            if (existingIndex > -1) {
                cart[existingIndex].quantity += 1;
            } else {
                cart.push(product);
            }

            updateUI();
            
            // Feedback visual
            const originalText = e.target.innerText;
            e.target.innerText = "¡AÑADIDO!";
            e.target.classList.add('btn-success-anim');
            setTimeout(() => {
                e.target.innerText = originalText;
                e.target.classList.remove('btn-success-anim');
            }, 1000);
        }

        // B) ELIMINAR DEL CARRITO (Dentro del modal)
        if (e.target.classList.contains('btn-remove')) {
            const idToRemove = e.target.getAttribute('data-id');
            cart = cart.filter(item => item.id !== idToRemove);
            updateUI();
            renderCart(); 
        }
    });

    // 6. Botón para ir al Checkout (Confirmar Pedido)
    btnConfirm?.addEventListener('click', () => {
        if (cart.length === 0) {
            alert("Tu carrito está vacío. ¡Agrega unas alitas antes de confirmar!");
            return;
        }
        
        // Sincronizamos por última vez antes de saltar de página
        localStorage.setItem('bior_cart', JSON.stringify(cart));
        window.location.href = 'checkout.php';
    });

    // Inicialización
    updateUI();
};