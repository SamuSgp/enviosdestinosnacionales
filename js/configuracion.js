function mostrarContenido(pagina, elemento) {
    // Ocultar todos los elementos de contenido
    document.querySelectorAll('.content').forEach(function(el) {
        el.style.display = 'none';
    });

    // Mostrar solo el elemento de contenido de la página seleccionada
    document.getElementById(pagina).style.display = 'block';

    // Quitar la clase "active" de todos los enlaces
    document.querySelectorAll('.navbar a').forEach(function(el) {
        el.classList.remove('active');
    });

    // Agregar la clase "active" al enlace seleccionado
    elemento.classList.add('active');
}

const montoInput = document.getElementById('monto');
montoInput.addEventListener('input', function() {
        // Formatear el número con comas
        const valor = this.value.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        this.value = valor;
});