<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Juego.php';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function mostrarTarjetaJuego(Juego $juego, int $nivelTitulo = 2): void
{
    $etiquetaTitulo = 'h' . $nivelTitulo;
    $titulo = escapar($juego->obtenerTitulo());
    $categoria = escapar($juego->obtenerCategoria()->obtenerNombre());
    $imagen = escapar($juego->obtenerImagen());
    $descripcion = escapar($juego->obtenerDescripcion());
    ?>
    <article class="card-producto">
        <div>
            <img src="<?= $imagen ?>" alt="Portada de <?= $titulo ?>" class="card-img">
            <span class="badge"><?= $categoria ?></span>
            <<?= $etiquetaTitulo ?> class="card-title"><?= $titulo ?></<?= $etiquetaTitulo ?>>
            <p class="detalle-descripcion"><?= $descripcion ?></p>
        </div>
        <div>
            <p class="card-price"><?= escapar($juego->obtenerPrecioFormateado()) ?></p>
            <?php mostrarDisponibilidad($juego); ?>
            <a href="juego-detalle.php?id=<?= $juego->obtenerId() ?>" class="btn-primary btn-block">Ver detalle de <?= $titulo ?></a>
        </div>
    </article>
    <?php
}

function mostrarDisponibilidad(Juego $juego): void
{
    if ($juego->hayDisponibilidad()) {
        echo '<p class="form-help">Disponible (' . $juego->obtenerStock() . ' en stock)</p>';
        return;
    }

    echo '<p class="form-help">Agotado</p>';
}