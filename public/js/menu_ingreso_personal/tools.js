// tools.js

// Función de ajuste global que maneja el padding del card-body
function ajustarCardBody() {
    const header = document.getElementById("encabezado_personal");
    const cardBody = document.getElementById("listado_personal");

    if (header && cardBody) {
        const headerHeight = header.offsetHeight;

        // Ajustar el padding-top del card-body al tamaño actual del header
        cardBody.style.paddingTop = `${headerHeight}px`;
    }
}

// Función que asegura que el ajuste se ejecute siempre que sea necesario
function InicizarAjustar() {
    // Espera a que el DOM se haya actualizado antes de ajustar
    setTimeout(ajustarCardBody, 0);
}

// Ejemplo de un evento para manejar cambios en el tamaño del header (si el tamaño cambia dinámicamente)
window.addEventListener('resize', function () {
    InicizarAjustar(); // Ajusta el padding cuando el tamaño de la ventana cambie
});