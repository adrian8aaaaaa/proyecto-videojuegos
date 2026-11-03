<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Tec - Videojuegos</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Gaming Tec</h1>
        <nav>
            <a href="index.php" class="nav-link">Inicio</a>
            <a href="juegos.php" class="nav-link">Catálogo</a>
            <a href="contacto.php" class="nav-link">Contacto</a>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h2>Catálogo de Videojuegos</h2>
            <a href="alta-juego.php" class="btn-primary">+ Agregar Juego</a>
        </div>

        <section class="grid">
            <article class="card-producto">
                <div>
                    <span class="badge">Aventura</span>
                    <h3 class="card-title">The Legend of Zelda: Tears of the Kingdom</h3>
                    <p class="card-price">$1,399.00 MXN</p>
                </div>
                <a href="juego-detalle.php?id=1" class="btn-secondary">Ver detalle</a>
            </article>

            <article class="card-producto">
                <div>
                    <span class="badge">RPG</span>
                    <h3 class="card-title">Elden Ring</h3>
                    <p class="card-price">$1,199.00 MXN</p>
                </div>
                <a href="juego-detalle.php?id=2" class="btn-secondary">Ver detalle</a>
            </article>

            <article class="card-producto">
                <div>
                    <span class="badge">Plataformas</span>
                    <h3 class="card-title">Super Mario Bros. Wonder</h3>
                    <p class="card-price">$1,299.00 MXN</p>
                </div>
                <a href="juego-detalle.php?id=3" class="btn-secondary">Ver detalle</a>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Gaming Tec. Todos los derechos reservados.</p>
    </footer>
</body>
</html>