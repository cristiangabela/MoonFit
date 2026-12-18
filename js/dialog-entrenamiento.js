/**
 * Gestiona la apertura y cierre de la ventana de diálogo para el ejemplo de rutina de entrenamiento
 */

/*
 * Diálogo para encontrar entrenamiento.
 */
const dialogoEntrenamiento = document.getElementById("dialog-entrenamiento");
const botonEntrenamiento = document.getElementById("hero-boton-main");
const cerrarEntrenamiento = document.getElementById("cerrar-entrenamiento");

botonEntrenamiento.addEventListener("click", function() {
    dialogoEntrenamiento.showModal();
});

cerrarEntrenamiento.addEventListener("click", function() {
    dialogoEntrenamiento.close();
});
