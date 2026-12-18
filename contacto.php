<?php 
$cssPagina='./css/contacto.css';
include_once ("./includes/cabecera.php");
?>

    <main>
        


    </main>
    <dialog id="dialog-acceso" class="dialog">
        <h2>Acceso</h2>
        <form id="form-acceso" method="POST" action="" name="form-acceso">
            <label for="nombre">Introduce tu nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre de usuario" required>
            <label for="pass">Introduce tu contraseña</label>
            <input type="password" name="password" id="password" placeholder="Contraseña" pattern="[a-zA-Z0-9]{8,16}"required>
            <input type="submit" name="enviar" id="enviar" value="Entrar">
        </form>
    </dialog>
  
    <script src="./js/slider.js"></script>
    <script src="./js/dialog.js"></script>
<?php include_once ("./includes/footer.php"); ?>
