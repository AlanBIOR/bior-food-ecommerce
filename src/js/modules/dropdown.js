// src/js/modules/dropdown.js
export const initUserDropdown = () => {
    const userDropdown = document.getElementById('userDropdown');
    if (!userDropdown) return;

    const triggerBtn = userDropdown.querySelector('.btn-user-trigger');

    triggerBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation(); 
        userDropdown.classList.toggle('active');
        console.log("Menú activado"); // Esto nos dirá si ya funciona
    });

    document.addEventListener('click', (e) => {
        if (!userDropdown.contains(e.target)) {
            userDropdown.classList.remove('active');
        }
    });
};