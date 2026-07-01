document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("menuToggle");
    const links = document.getElementById("navLinks");

    toggle.addEventListener("click", () => {
        links.classList.toggle("active");
    });

    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            links.classList.remove('active');
        });
    });

    // Validación simple: fecha de salida no puede ser anterior a la de entrada
    const entrada = document.querySelector('input[name="fecha_entrada"]');
    const salida = document.querySelector('input[name="fecha_salida"]');
    if (entrada && salida) {
        entrada.addEventListener('change', () => {
            salida.min = entrada.value;
        });
    }
});
