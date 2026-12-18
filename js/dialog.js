/**
 * Gestiona la apertura y cierre de la ventana de diálogo para el inicio de sesión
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
if (cerrarAcceso) {
    cerrarAcceso.addEventListener("click", function() {
        dialogoAcceso.close();
    });
}