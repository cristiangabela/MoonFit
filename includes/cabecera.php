<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu gimnasio MoonFit</title>
    <link rel="stylesheet" href="./css/style.css">
    <?php
    if (isset($cssPagina)) {
    ?>
        <link rel="stylesheet" href="<?php echo $cssPagina ?>">
    <?php
    }
    ?>
    <link rel="icon" type="image/png" href="./public/favicon-dark-512.png">
</head>

<body>
    <header>
        <div class="brand">
            <a href="./index.php">
                <img class="logo" src="./public/favicon.svg" alt="Logotipo de Moonfit">
                <h3>MoonFit</h3>
            </a>
        </div>

        <nav class="nav-acceso">
            <a href="./index.php">Inicio</a>
            <a href="./actividades.php">Actividades</a>
            <a href="./instalaciones.php">Instalaciones</a>
            <a href="./tarifas.php">Tarifas</a>
            <a href="./contacto.php">Contacto</a>
        </nav>

        <div class="botones">
            <ul class="botones-nav">
                <li><button id="registro" class="boton-nav">Hazte Socio</button></li>
                <li><button class="login boton-nav">Acceso usuario</button></li>
            </ul>
        </div>

    </header>