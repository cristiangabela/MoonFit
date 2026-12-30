<?php
include_once("./includes/public/cabecera.php");
require_once("./includes/public/provisionalListaTarifas.php");
?>
<main>
    <section id="fondo-tarifas" class="hero fondo">
        <div class="hero-texto">
            <span class="hero-subtitulo">TARIFAS</span>
            <h1> Tu plan.</h1>
            <h1> Tus objetivos.</h1>
            <h1> Tu evolución.</h1>
            <p>Descubre en MoonFit espacios pensados para llevar<br>cada entrenamiento al siguiente nivel.</p>
        </div>
        <div class="botones-hero">
            <a href="#tarifas" class="boton boton-primario boton-hero">Elige tu tarifa<i class="fa-solid fa-arrow-down"></i></a>
        </div>
    </section>
    <section id="tarifas" class="seccion-intro">
        <h4>TARIFAS MOONFIT</h4>
        <h2>Entrena a tu ritmo, sin letra pequeña</h2>
        <p>Consulta nuestras cuotas y encuentra el plan que mejor encaja contigo</p>
    </section>
    <section id="lista-tarifas" class="tarjetas hero2">
        <?php
        foreach ($tarifas as $tarifa) {
        ?>
            <article class="tarjeta <?php echo $tarifa['destacada'] ? 'destacada':'' ?>">
                <h2><?php echo htmlspecialchars($tarifa['nombre']); ?></h2>
                <h3><?php echo htmlspecialchars($tarifa['precio']) ?>€/mes</h3>
                <h3><?php echo htmlspecialchars($tarifa['descripcion']) ?></h3>
                <ul>
                    <?php
                    foreach ($tarifa['ventajas'] as $ventaja) {
                    ?>
                        <li>
                            
                            <h4><i class="fa-regular fa-check-square"></i> <?php echo htmlspecialchars($ventaja) ?></h4>
                        </li>
                    <?php
                    }
                    ?>
                </ul>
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