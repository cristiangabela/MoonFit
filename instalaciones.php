<?php
$cssPagina = './css/instalaciones.css';
include_once("./includes/cabecera.php");
?>

<main class="instalaciones">
    <section class="instalaciones-hero">
        <div class="instalaciones-hero-texto texto-oscuro">
            <h1> Tu espacio para moverte y progresar</h1>
            <h2> En MoonFit encontrarás distintas zonas de entrenamiento</h2>
        </div>
        <img src="./images/instalaciones/general.webp" alt="Vista general del centro">

    </section>

    <section class="instalaciones-hero2">
        <article>
            <div class="instalaciones-hero2-texto texto-oscuro">
                <h2>Zona de peso libre</h2>
                <h3 class="p-instalaciones">Entrena fuerza y trabaja cada grupo muscular con mancuernas, barras y discos.</h3>
            </div>
            <img class="img-instalaciones" src="./images/instalaciones/pesoLibre.webp" alt="Zona de pesos libres">
        </article>
        <article>
            <div class="instalaciones-hero2-texto texto-oscuro">
                <h2>Zona de máquinas</h2>
                <h3 class="p-instalaciones">Encuentra diferentes equipos para realizar ejercicios guiados y entrenar a tu ritmo</h3>
            </div>
            <img class="img-instalaciones" src="./images/instalaciones/maquinas.webp" alt="Zona de máquinas">
        </article>
        <article>
            <div class="instalaciones-hero2-texto texto-oscuro">
                <h2>Funcional</h2>
                <h3 class="p-instalaciones">Mejora tu fuerza, coordinación y movilidad con ejercicios dinámicos</h3>
            </div>
            <img class="img-instalaciones" src="./images/instalaciones/funcional.webp" alt="Zona de funcional">

        </article>
        <article>
            <div class="instalaciones-hero2-texto texto-oscuro">
                <h2>Zona de cardio</h2>
                <h3 class="p-instalaciones">Trabaja tu resistencia con equipos pensados para mantenerte en movimiento</h3>
            </div>
            <img class="img-instalaciones" src="./images/instalaciones/cardio.webp" alt="Zona de cardio">
        </article>
    </section>




</main>

<?php 
include_once("./includes/dialog-acceso.php");
include_once("./includes/footer.php");
?>