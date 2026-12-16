<?php include_once("./includes/cabecera.php"); ?>
<main>
    <section class="hero">
        <div class="slider">
            <img src="./images/slider/slider1.png" class="slide activo" alt="Hombre entrenando">
            <img src="./images/slider/slider2.png" class="slide" alt="Mujer entrenando">
            <img src="./images/slider/slider3.jpg" class="slide" alt="Clase grupal">
        </div>
        <div class="hero-texto">
            <span class="hero-subtitulo">MOONFIT FITNESS CLUB</span>
            <h1>Tu entrenamiento.</h1>
            <h1>Tu progreso.</h1>
            <h1>Tu espacio.</h1>
            <p>Entrena con un plan, reserva tus actividades y sigue cada avance <br>en un espacio diseñado para ti
            </p>
        </div>
        <div class="botones-hero">
            <button id="hero-boton-main" class="hero-boton">Encuentra tu entrenamiento</button>
            <button id="hero-boton-segundo" class="hero-boton">Conoce MoonFit</button>
        </div>
    </section>
    <section id="beneficios">
        <article>
            <img class="iconos" src="./assets/iconos/mancuerna.svg" alt="">
            <div class="beneficio-texto">
                <h2>Tu entrenamiento</h2>
                <h3>Rutinas detalladas y planes adaptados</h3>
            </div>
        </article>
        <article>

            <img class="iconos" src="./assets/iconos/calendario.svg" alt="">
            <div class="beneficio-texto">
                <h2>Reservas sencillas</h2>
                <h3>Consulta horarios y reserva tu plaza en segundos</h3>
            </div>
        </article>
        <article>
            <img class="iconos" src="./assets/iconos/stats.svg" alt="">
            <div class="beneficio-texto">
                <h2>Progeso visible</h2>
                <h3>Sigue tu evolución, tus marcas y tus objetivos personales</h3>
            </div>
        </article>
    </section>
    <section class="hero2">
        <div class="columnas" id="columna1">
            <h4>UNA EXPERIENCIA CONECTADA</h4>
            <h2>Todo lo que necesitas para avanzar</h2>
            <p>MoonFit conecta a los socios y profesionales del gimnasio para que cada entrenamiento tenga un
                propósito y cada progreso quede registrado.</p>
            <ul>
                <li><img class="icono-check iconos" src="./assets/iconos/check.svg" alt="">Rutinas siempre
                    actualizadas por tu entrenador</li>
                <li><img class="icono-check iconos" src="./assets/iconos/check.svg" alt="">Clases, horarios y
                    reservas en tiempo real</li>
                <li><img class="icono-check iconos" src="./assets/iconos/check.svg" alt="">Evolución y objetivos en
                    un panel personal</li>
            </ul>
            <button class="login" id="boton-tu-espacio">
                Explora tu espacio
                <img src="./assets/iconos/flecha-der.svg" alt="">
            </button>
        </div>
        <div class="columnas" id="columna2">
            <img id="dashboard" src="./images/dashboard.webp" alt="Dashboard del panel personal de MoonFit">
        </div>
    </section>
</main>
<dialog id="dialog-acceso" class="dialog">
    <h2>ACCESO</h2>
    <form id="form-acceso" method="POST" action="" name="form-acceso">
        <label for="nombre">Introduce tu nombre</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre de usuario" required>
        <label for="password">Introduce tu contraseña</label>
        <input type="password" name="password" id="password" placeholder="Contraseña" pattern="[a-zA-Z0-9]{8,16}"
            title="La contraseña debe tener entre 8 y 16 caracteres alfanuméricos." required>

        <input type="submit" name="enviar" id="enviar" value="Entrar">
        <a href="recuperar-password.php" class="recuperar-password">
            ¿Has olvidado tu contraseña?
        </a>
    </form>
    <div class="registro">
        <p>¿Todavía no tienes una cuenta?</p>
        <a href="registro.php">Regístrate en MoonFit</a>
    </div>
    <div id="boton-cerrar">
        <button type="button" id="cerrar-acceso">Cerrar</button>
    </div>
</dialog>
<dialog id="dialog-entrenamiento" class="dialog">
    <h2>ENCUENTRA TU ENTRENAMIENTO</h2>
    <form id="f-entrenamiento" name="f-entrenamiento" method="GET" action="">
        <label for="objetivo">¿Cuál es tu objetivo?</label>
        <select id="objetivo" name="objetivo" required>
            <option value="">Selecciona tu objetivo</option>
            <option value="perder-peso">Perder peso</option>
            <option value="ganar-musculo">Ganar masa muscular</option>
            <option value="mejorar-resistencia">Mejorar mi resistencia</option>
            <option value="mantenerme">Mantenerme en forma</option>
            <option value="bienestar">Mejorar mi bienestar</option>
        </select>
        <label for="nivel">¿Cuál es tu nivel?</label>
        <select id="nivel" name="nivel" required>
            <option value="">Selecciona tu objetivo</option>
            <option value="principiante">Principiante</option>
            <option value="medio">Intermedio</option>
            <option value="avanzado">Avanzado</option>
        </select>
        <label for="modalidad">¿Qué tipo de entrenamiento prefieres?</label>
        <select id="modalidad" name="modalidad" required>
            <option value="">Selecciona una modalidad</option>
            <option value="fuerza">Entrenamiento de fuerza</option>
            <option value="cardio">Cardio</option>
            <option value="colectivas">Clases colectivas</option>
            <option value="funcional">Entrenamiento funcional</option>
            <option value="flexibilidad">Flexibilidad y movilidad</option>
            <option value="indiferente">Me da igual</option>
        </select>
        <label for="frecuencia">¿Cuántos días puedes entrenar?</label>
        <select id="frecuencia" name="frecuencia" required>
            <option value="">Selecciona los días</option>
            <option value="2">2 días por semana</option>
            <option value="3">3 días por semana</option>
            <option value="4">4 días por semana</option>
            <option value="5">5 o más días por semana</option>
        </select>
        <div class="formulario-botones">
            <button type="submit">Buscar entrenamiento</button>
            <button type="button" id="cerrar-entrenamiento">Cancelar</button>
        </div>
    </form>
</dialog>
<script src="./js/slider.js"></script>
<script src="./js/dialog.js"></script>
<script src="./js/dialog-entrenamiento"></script>
<?php include_once("./includes/footer.php"); ?>