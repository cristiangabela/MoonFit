<dialog id="dialog-acceso" class="dialog">
    <h2>Acceso</h2>
    <form id="form-acceso" method="POST" action="" name="form-acceso">
        <label for="nombre">Introduce tu nombre</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre de usuario" required>
        <label for="pass">Introduce tu contraseña</label>
        <input type="password" name="pass" id="pass" placeholder="Contraseña" pattern="[a-zA-Z0-9]{8,16}" required>
        <input type="submit" name="enviar" id="enviar" class="boton boton-primario boton-sm boton-bloque" value="Entrar">
        <a class="recuperar-password" href="#">¿Has olvidado tu contraseña?</a>
        <p class="registro">¿No tienes cuenta? <a href="#">Regístrate</a></p>
        <button type="button" id="cerrar-acceso" class="boton boton-contorno boton-sm alinear-fin">Salir</button>
    </form>
</dialog>
<script src="./js/dialog.js"></script>