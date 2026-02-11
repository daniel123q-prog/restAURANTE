<?php
include "clases.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($restaurante->nombre) ?> - Platos</title>
<link rel="stylesheet" href="estilos.css" />
</head>
<body>

<header>
    <h1><?= htmlspecialchars($restaurante->nombre) ?></h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="bebidas.php">Bebidas</a>
    </nav>
</header>

<main>
    <h2>Platos</h2>

    <nav class="subnav">
        <a href="#criollo">Comida Criolla</a>
        <a href="#fusion">Comida Fusión</a>
    </nav>

    <section id="criollo" class="categoria">
        <h3>Comida Criolla</h3>
        <div class="cards">
            <?php
            $criollos = $restaurante->obtenerPlatosPorTipo('criollo');
            foreach ($criollos as $plato): ?>
            <article class="card">
                <img src="<?= $plato->imagen ?>" alt="<?= htmlspecialchars($plato->nombre) ?>" />
                <h4><?= htmlspecialchars($plato->nombre) ?></h4>
                <p><?= htmlspecialchars($plato->descripcion) ?></p>
                <p class="precio">S/ <?= number_format($plato->precio, 2) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="fusion" class="categoria">
        <h3>Comida Fusión</h3>
        <div class="cards">
            <?php
            $fusion = $restaurante->obtenerPlatosPorTipo('fusion');
            foreach ($fusion as $plato): ?>
            <article class="card">
                <img src="<?= $plato->imagen ?>" alt="<?= htmlspecialchars($plato->nombre) ?>" />
                <h4><?= htmlspecialchars($plato->nombre) ?></h4>
                <p><?= htmlspecialchars($plato->descripcion) ?></p>
                <p class="precio">S/ <?= number_format($plato->precio, 2) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer>
    <p>&copy; <?= date("Y") ?> <?= htmlspecialchars($restaurante->nombre) ?>. Todos los derechos reservados.</p>
</footer>

</body>
</html>
