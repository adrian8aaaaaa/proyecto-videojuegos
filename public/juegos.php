<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioJuegos.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$repositorio = new RepositorioJuegos(__DIR__ . '/../datos/datos.json');
$juegos = $repositorio->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Gaming Tec</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Gaming Tec</h1>
        <nav aria-label="Navegación principal">
            <a href="index.php" class="nav-link">Inicio</a>
            <a href="juegos.php" class="nav-link active" aria-current="page">Catálogo</a>
            <a href="alta-juego.php" class="nav-link">Agregar Juego</a>
            <a href="contacto.php" class="nav-link">Contacto</a>
        </nav>
    </header>

    <main>
        <h2>Catálogo de Videojuegos</h2>
        <div class="grid">
            <?php foreach ($juegos as $juego): ?>
                <?php mostrarTarjetaJuego($juego, 3); ?>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Gaming Tec - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
