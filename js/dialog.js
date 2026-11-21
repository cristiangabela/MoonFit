/**
 * Gestiona la apertura y cierre de las ventanas de diálogo
 */

/*
 * Diálogo de inicio de sesión.
 */
const dialogoAcceso = document.getElementById("dialog-acceso");
// Botón para abrir el diálogo de inicio de sesión.
const botonesLogin = document.querySelectorAll(".login");
// Botón para cerrar el diálogo de inicio de sesión.
const cerrarAcceso = document.getElementById("cerrar-acceso");
// Abre el diálogo de acceso.
botonesLogin.forEach(function(boton){
boton.addEventListener("click", function() {
    dialogoAcceso.showModal();
});
});
// Cierra el diálogo de acceso.
cerrarAcceso.addEventListener("click", function() {
    dialogoAcceso.close();
});

/**
 * Diálogo de búsqueda de entrenamientos.
 */
const dialogoEntrenamiento = document.getElementById("dialog-entrenamiento");
// Botón para abrir el diálogo de búsqueda de entrenamientos.
const botonEntrenamiento = document.getElementById("hero-boton-main");
// Botón para cerrar el diálogo de búsqueda de entrenamientos.
const cerrarEntrenamiento = document.getElementById("cerrar-entrenamiento");
// Abre el diálogo de entrenamiento.
botonEntrenamiento.addEventListener("click", function() {
    dialogoEntrenamiento.showModal();
});
// Cierra el diálogo de entrenamiento.
cerrarEntrenamiento.addEventListener("click", function() {
    dialogoEntrenamiento.close();
});