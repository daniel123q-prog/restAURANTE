<?php
include "clases.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($restaurante->nombre) ?> - Bebidas</title>
<link rel="stylesheet" href="estilos.css" />
</head>
<body>

<header>
    <h1><?= htmlspecialchars($restaurante->nombre) ?></h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="platos.php">Platos</a>
    </nav>
</header>

<main>
    <h2>Bebidas</h2>

    <nav class="subnav">
        <a href="#gaseosa">Gaseosas</a>
        <a href="#refresco">Refrescos</a>
        <a href="#cerveza">Cervezas</a>
    </nav>

    <section id="gaseosa" class="categoria">
        <h3>Gaseosas</h3>
        <div class="cards">
            <?php
            $gaseosas = $restaurante->obtenerBebidasPorCategoria('gaseosa');
            foreach ($gaseosas as $bebida): ?>
            <article class="card">
                <img src="<?= $bebida->imagen ?>" alt="<?= htmlspecialchars($bebida->nombre) ?>" />
                <h4><?= htmlspecialchars($bebida->nombre) ?></h4>
                <p class="precio">S/ <?= number_format($bebida->precio, 2) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="refresco" class="categoria">
        <h3>Refrescos</h3>
        <div class="cards">
            <?php
            $refrescos = $restaurante->obtenerBebidasPorCategoria('refresco');
            foreach ($refrescos as $bebida): ?>
            <article class="card">
                <img src="<?= $bebida->imagen ?>" alt="<?= htmlspecialchars($bebida->nombre) ?>" />
                <h4><?= htmlspecialchars($bebida->nombre) ?></h4>
                <p class="precio">S/ <?= number_format($bebida->precio, 2) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="cerveza" class="categoria">
        <h3>Cervezas</h3>
        <div class="cards">
            <?php
            $cervezas = $restaurante->obtenerBebidasPorCategoria('cerveza');
            foreach ($cervezas as $bebida): ?>
            <article class="card">
                <img src="<?= $bebida->imagen ?>" alt="<?= htmlspecialchars($bebida->nombre) ?>" />
                <h4><?= htmlspecialchars($bebida->nombre) ?></h4>
                <p class="precio">S/ <?= number_format($bebida->precio, 2) ?></p>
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
