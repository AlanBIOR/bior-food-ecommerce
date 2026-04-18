export const initSelection = () => {
    const choices = document.querySelectorAll('.choice');

    choices.forEach(choice => {
        choice.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            
            // Si es Birria (próximamente) o no tiene URL, no hacemos nada
            if (!url || url === '#') return;

            // 1. Iniciamos la animación
            choices.forEach(c => {
                if (c === this) {
                    c.classList.add('expanding');
                } else {
                    c.classList.add('shrinking');
                }
            });

            // 2. Esperamos a que la expansión esté casi completa para redirigir
            setTimeout(() => {
                // Desvanecimiento final del body para una transición suave a la otra página
                document.body.style.transition = "opacity 0.4s ease";
                document.body.style.opacity = "0";

                setTimeout(() => {
                    window.location.href = url;
                }, 400);
            }, 700); // Un poco antes de que termine el 0.8s del CSS
        });
    });
};