<?php
include_once("./includes/public/cabecera.php");
require_once("./includes/public/provisionalListaActividades.php");
?>
<main>
  <section id="fondo-actividades" class="hero fondo">
    <div class="hero-texto">
      <span class="hero-subtitulo">ACTIVIDADES</span>
      <h1>Movimiento.</h1>
      <h1>Energía.</h1>
      <h1>Motivación.</h1>
      <p>Encuentra tu actividad ideal y disfruta de cada entrenamiento en MoonFit</p>
    </div>
    <div class="botones-hero">
      <a href="#actividades" class="boton boton-primario boton-hero">Descubre las actividades<i class="fa-solid fa-arrow-down"></i></a>
    </div>
  </section>
  <section id="actividades" class="seccion-intro">

    <h4>ACTIVIDADES MOONFIT</h4>
    <h2>Siempre hay algo nuevo</h2>
    <p>Descubre nuestras actividades y las nuevas propuestas que vamos incorporando.</p>

  </section>
  <section id="lista-actividades" class="tarjetas hero2">
    <?php
    foreach ($actividades as $actividad) {
    ?>
      <article class="tarjeta">
        <img src="<?php echo htmlspecialchars($actividad['imagen']) ?>" alt="<?php echo htmlspecialchars($actividad['nombre']) ?>">
        <h2><?php echo htmlspecialchars($actividad['nombre']); ?></h2>
        <p><?php echo htmlspecialchars($actividad['descripcion']); ?></p>

      </article>
    <?php
    }
    ?>
  </section>
</main>
<?php
include_once("./includes/public/dialog-acceso.php");
include_once("./includes/public/footer.php");
?>