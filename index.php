<?php
include_once("./includes/cabecera.php");
?>
<main>
    <section class="hero">
        <div class="slider">
            <div id="fondo-index-slide1" class="slide activo"></div>
            <div id="fondo-index-slide2" class="slide"></div>
            <div id="fondo-index-slide3" class="slide"></div>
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
            <a href="#beneficios" class="boton boton-primario boton-hero">Conoce MoonFit<i class="fa-solid fa-arrow-down"></i></a>
            <button id="hero-boton-main" class="boton boton-secundario boton-hero">Encuentra tu entrenamiento</button>
        </div>
    </section>
    <section id="beneficios">
        <article>
            <img class="iconos" src="./assets/iconos/mancuerna.svg" alt="">
            <div class="beneficio-texto texto-oscuro">
                <h2>Tu entrenamiento</h2>
                <h3>Rutinas detalladas y planes adaptados</h3>
            </div>
        </article>
        <article>

            <img class="iconos" src="./assets/iconos/calendario.svg" alt="">
            <div class="beneficio-texto texto-oscuro">
                <h2>Reservas sencillas</h2>
                <h3>Consulta horarios y reserva tu plaza en segundos</h3>
            </div>
        </article>
        <article>
            <img class="iconos" src="./assets/iconos/stats.svg" alt="">
            <div class="beneficio-texto texto-oscuro">
                <h2>Progreso visible</h2>
                <h3>Sigue tu evolución, tus marcas y tus objetivos personales</h3>
            </div>
        </article>
    </section>
    <section class="hero2 hero2-columnas">
        <div id="columna1">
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
            <button class="boton boton-primario boton-sm boton-icono login" id="boton-tu-espacio">
                Explora tu espacio
                <img src="./assets/iconos/flecha-der.svg" alt="">
            </button>
        </div>
        <div id="columna2">
            <img id="dashboard" src="./images/dashboard.webp" alt="Dashboard del panel personal de MoonFit">
        </div>
    </section>
</main>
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
            <option value="">Selecciona tu nivel</option>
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
            <button type="submit" class="boton boton-primario boton-sm">Buscar entrenamiento</button>
            <button type="button" id="cerrar-entrenamiento" class="boton boton-contorno boton-sm">Cancelar</button>
        </div>
    </form>
</dialog>
<script src="./js/dialog-entrenamiento.js"></script>
<script src="./js/slider.js"></script>
<?php
include_once("./includes/dialog-acceso.php");
include_once("./includes/footer.php");
?>