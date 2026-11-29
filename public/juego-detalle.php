<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioJuegos.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$repositorio = new RepositorioJuegos(__DIR__ . '/../datos/datos.json');
$idSolicitado = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$juegoEncontrado = true;
$juego = null;

try {
    $juego = $repositorio->buscarPorId($idSolicitado);
} catch (OutOfBoundsException $error) {
    $juegoEncontrado = false;
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $juegoEncontrado ? escapar($juego->obtenerTitulo()) : 'Juego no encontrado' ?> - Gaming Tec</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Gaming Tec</h1>
        <nav aria-label="Navegación principal">
            <a href="index.php" class="nav-link">Inicio</a>
            <a href="juegos.php" class="nav-link">Catálogo</a>
            <a href="alta-juego.php" class="nav-link">Agregar Juego</a>
            <a href="contacto.php" class="nav-link">Contacto</a>
        </nav>
    </header>

    <main>
        <?php if ($juegoEncontrado && $juego !== null): ?>
            <div class="card-producto detalle-card">
                <img src="<?= escapar($juego->obtenerImagen()) ?>" alt="Portada de <?= escapar($juego->obtenerTitulo()) ?>" class="card-img-large">
                <span class="badge"><?= escapar($juego->obtenerCategoria()->obtenerNombre()) ?></span>
                <h2 class="detalle-titulo"><?= escapar($juego->obtenerTitulo()) ?></h2>
                <p class="detalle-descripcion"><?= escapar($juego->obtenerDescripcion()) ?></p>
                <p class="card-price detalle-precio"><?= escapar($juego->obtenerPrecioFormateado()) ?></p>
                <?php mostrarDisponibilidad($juego); ?>
                <div class="acciones-detalle">
                    <a href="#" class="btn-primary">Comprar Ahora</a>
                    <a href="juegos.php" class="btn-secondary">Volver al Catálogo</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card-producto detalle-card">
                <h2 class="detalle-titulo">Juego no encontrado</h2>
                <p class="detalle-descripcion">El videojuego que buscas no existe o el identificador solicitado no es válido.</p>
                <div class="acciones-detalle">
                    <a href="juegos.php" class="btn-primary">Volver al Catálogo</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 Gaming Tec - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
