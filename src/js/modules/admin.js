// src/js/modules/admin.js

// 1. Función para cambiar entre pestañas sin saltos
export const initAdminTabs = () => {
    const navItems = document.querySelectorAll('.admin-nav-menu .nav-item');
    const sections = document.querySelectorAll('.admin-section');

    if (navItems.length === 0) return;

    const switchTab = (targetId) => {
        // 1. Cambiar estado visual de los botones
        navItems.forEach(nav => {
            nav.classList.toggle('active', nav.getAttribute('data-target') === targetId);
        });
        
        // 2. Cambiar estado visual de las secciones
        sections.forEach(sec => {
            if (sec.id === targetId) {
                sec.style.display = 'block';
                sec.classList.add('active');
            } else {
                sec.style.display = 'none';
                sec.classList.remove('active');
            }
        });
    };

    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault(); // Previene cualquier comportamiento nativo por si acaso
            const target = item.getAttribute('data-target');
            
            // LA CLAVE AQUÍ: Cambia la URL silenciosamente sin hacer scroll
            window.history.replaceState(null, null, `#${target}`);
            
            switchTab(target);
        });
    });

    // Leer el Hash al cargar la página para abrir la pestaña correcta (ej. al recargar tras borrar un producto)
    const currentHash = window.location.hash.replace('#', '');
    if (currentHash) {
        switchTab(currentHash);
    } else {
        // Por defecto abrimos productos si no hay hash
        switchTab('productos');
    }
};

// 2. Función de Modales y Acciones
export const initAdminModals = () => {
    const modal = document.getElementById('modalProducto');
    const btnNuevo = document.querySelector('.btn-primary.btn-sm'); 
    const modalPedido = document.getElementById('modalGestionPedido');
    const formPedido = document.getElementById('formGestionPedido');
    const btnEliminarPedido = document.getElementById('btn-eliminar-pedido');
    
    if (!modal || !btnNuevo) return;

    const openModal = (mode = 'nuevo', data = null) => {
        const title = document.getElementById('modalTitle');
        const form = modal.querySelector('form');
        
        if (mode === 'editar') {
            title.innerText = 'Editar Producto';
            document.getElementById('prod_id').value = data.id;
            document.getElementById('prod_nombre').value = data.nombre;
            document.getElementById('prod_desc').value = data.desc;
            document.getElementById('prod_p5').value = data.p5;
            document.getElementById('prod_p10').value = data.p10;
            document.getElementById('prod_p20').value = data.p20;
        } else {
            title.innerText = 'Nuevo Producto';
            form.reset();
            document.getElementById('prod_id').value = '';
        }
        modal.classList.add('active');
    };

    btnNuevo.addEventListener('click', () => openModal('nuevo'));

    document.addEventListener('click', async (e) => {
        
        // A. Lógica de EDICIÓN de producto
        if (e.target.classList.contains('edit') || e.target.closest('.edit')) {
            const btn = e.target.classList.contains('edit') ? e.target : e.target.closest('.edit');
            const row = btn.closest('tr');
            const data = {
                id: row.getAttribute('data-id'),
                nombre: row.cells[1].querySelector('strong')?.innerText || row.cells[1].innerText,
                desc: row.cells[1].querySelector('small')?.innerText || '',
                p5: row.getAttribute('data-p5'),
                p10: row.getAttribute('data-p10'),
                p20: row.getAttribute('data-p20')
            };
            openModal('editar', data);
        }

        // B. Lógica del ENGRANE (⚙️) - Gestión de Pedidos
        const btnStatus = e.target.closest('.edit-status');
        if (btnStatus && modalPedido) {
            const pedidoId = btnStatus.getAttribute('data-id');
            const row = btnStatus.closest('tr');
            const estadoActual = row.querySelector('.status-badge').innerText.toLowerCase().trim();

            document.getElementById('display-id-pedido').innerText = pedidoId;
            document.getElementById('gestion-id-pedido').value = pedidoId;
            document.getElementById('gestion-estado-pedido').value = estadoActual;

            modalPedido.classList.add('active');
        }

        // C. Lógica de ELIMINAR producto con SweetAlert2
        if (e.target.classList.contains('delete') || e.target.closest('.delete')) {
            const btn = e.target.classList.contains('delete') ? e.target : e.target.closest('.delete');
            const row = btn.closest('tr');
            const id = row.getAttribute('data-id');
            const nombre = row.cells[1].querySelector('strong')?.innerText || "este producto";

            if (id) {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: `Vas a eliminar "${nombre}".`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff9f0a',
                    cancelButtonColor: '#2c2c2e',
                    confirmButtonText: 'Sí, eliminar',
                    background: '#1a1a1a',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Usamos ruta absoluta y el hash de productos
                        window.location.href = `/src/handlers/eliminar_producto.php?id=${id}#productos`;
                    }
                });
            }
        }
        
        // D. Cerrar Modales
        if (e.target.classList.contains('close-modal') || e.target === modal || e.target === modalPedido) {
            modal.classList.remove('active');
            modalPedido?.classList.remove('active');
        }
    });

    // E. Actualizar Estado del Pedido
    formPedido?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pedidoId = document.getElementById('gestion-id-pedido').value;
        const nuevoEstado = document.getElementById('gestion-estado-pedido').value;

        const formData = new FormData();
        formData.append('id', pedidoId);
        formData.append('estado', nuevoEstado);

        try {
            // Ruta absoluta
            const response = await fetch('/src/handlers/actualizar_estado_pedido.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();

            if (result.status === 'success') {
                // Al recargar, nos aseguramos de ir a la pestaña pedidos
                window.location.href = window.location.pathname + "?success=1#pedidos";
                location.reload();
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (err) {
            console.error(err);
            location.reload();
        }
    });

    // F. ELIMINAR PEDIDO con SweetAlert2
    btnEliminarPedido?.addEventListener('click', () => {
        const pedidoId = document.getElementById('gestion-id-pedido').value;
        
        Swal.fire({
            title: '¿Eliminar pedido?',
            text: `El pedido #${pedidoId} se borrará permanentemente.`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonText: 'Eliminar definitivamente',
            background: '#1a1a1a',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                // Ruta absoluta + hash
                window.location.href = `/src/handlers/eliminar_pedido.php?id=${pedidoId}#pedidos`;
            }
        });
    });
};