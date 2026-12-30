<?php
include_once("./includes/public/cabecera.php");
if (isset($_POST['enviar'])) {
    $nombre = trim($_POST['contacto-nombre']);
    $apellido = trim($_POST['contacto-apellidos']);
    $telefono = trim($_POST['contacto-telefono']);
    $correo = trim($_POST['contacto-mail']);
    $mensaje = trim($_POST['contacto-mensaje']);
    $tipo = ($_POST['tipo']);
}
?>

<main>
    <section id="fondo-contacto" class="hero fondo">
        <div class="hero-texto">
            <span class="hero-subtitulo">CONTACTO</span>
            <h1>Sin dudas.</h1>
            <h1>Sin complicaciones.</h1>
            <h1>Siempre contigo.</h1>
            <p>Contacta con MoonFit y estaremos encantados de resolver tus dudas.</p>
        </div>
        <div class="botones-hero">
            <a href="#form-contacto" class="boton boton-primario boton-hero">Ponte en contacto<i class="fa-solid fa-arrow-down"></i></a>
        </div>
    </section>
    <section class="hero2" id="contacto">
        <div id="fondo-form">
        <?php
        if (isset($_POST['enviar'])) {
            echo "<div class='respuesta'>";
            echo "<h2>Hola " . htmlspecialchars($nombre) . "</h2>";
            echo "<h3>Hemos recibido tu consulta, en breve te daremos una respuesta</h3>";
            echo "</div>";
        } else {
        ?>
            <form id="form-contacto" class="formulario-contacto" name="form-contacto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>#contacto" novalidate>
                <fieldset>
                    <legend>Cuentanos tus dudas</legend>
                    <label for="contacto-nombre">Nombre</label>
                    <input type="text" class="campo" id="contacto-nombre" pattern="[a-zA-ZÁÉÍÓÚáéíóú]+" name="contacto-nombre" placeholder="Tu nombre" required>
                    <p class="correcciones"></p>
                    <label for="contacto-apellidos">Apellidos</label>
                    <input type="text" class="campo" id="contacto-apellidos" name="contacto-apellidos" placeholder="Tus apellidos" required>
                    <p class="correcciones"></p>
                    <label for="contacto-telefono">Número de teléfono</label>
                    <input type="tel" class="campo" name="contacto-telefono" id="contacto-telefono" pattern="[0-9]{9}" required>
                    <p class="correcciones"></p>
                    <label for="contacto-mail">Correo</label>
                    <input type="email" class="campo" id="contacto-mail" name="contacto-mail" required placeholder="tu@correo.com">
                    <p class="correcciones"></p>
                    <label for="tipo">Tipo de consulta</label>
                    <select id="tipo" class="campo" name="tipo" required>
                        <option value="">--Selecciona un tipo--</option>
                        <option value="actividades">Actividades</option>
                        <option value="instalaciones">Instalaciones</option>
                        <option value="otros">Otros</option>
                    </select>
                    <p class="correcciones"></p>
                    <label for="contacto-mensaje">Cuéntanos tu consulta</label>
                    <textarea class="campo" cols="5" rows="10" id="contacto-mensaje" name="contacto-mensaje" required></textarea>
                    <p class="correcciones"></p>
                    <input class="boton boton-secundario" type="submit" id="enviar" name="enviar" value="Enviar">
                </fieldset>
            </form>
        <?php
        }
        ?>
        </div>
    </section>
</main>
<script src="./js/validarFormulario.js"></script>
<?php include_once("./includes/public/dialog-acceso.php"); ?>
<?php include_once("./includes/public/footer.php"); ?>