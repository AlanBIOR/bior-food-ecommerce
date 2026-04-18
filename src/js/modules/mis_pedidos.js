// src/js/modules/mis_pedidos.js

export const initMisPedidos = () => {
    const botonesCancelar = document.querySelectorAll('.btn-cancelar-pedido');
    
    if (botonesCancelar.length === 0) return;
    
    botonesCancelar.forEach(boton => {
        boton.addEventListener('click', () => {
            const pedidoId = boton.getAttribute('data-id');
            
            Swal.fire({
                title: '¿Cancelar Pedido?',
                text: "Si cancelas ahora, tu orden no será preparada.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30', 
                cancelButtonColor: '#2c2c2e',
                confirmButtonText: 'Sí, cancelar pedido',
                cancelButtonText: 'No, mantener',
                background: '#1a1a1a',
                color: '#fff'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const formData = new FormData();
                        formData.append('id', pedidoId);

                        // AQUI ESTÁ LA CLAVE: Cambiamos la URL al nuevo archivo
                        const response = await fetch('/src/handlers/cancelar_pedido_usuario.php', {
                            method: 'POST',
                            body: formData
                        });
                        
                        const res = await response.json();
                        
                        if (res.status === 'success') {
                            Swal.fire({
                                title: 'Cancelado',
                                text: 'Tu pedido ha sido cancelado exitosamente.',
                                icon: 'success',
                                background: '#1a1a1a',
                                color: '#fff',
                                confirmButtonColor: '#ff9f0a'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Hubo un fallo al conectar con el servidor', 'error');
                    }
                }
            });
        });
    });
};