<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Tec - Agregar Juego</title>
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
        <section>
            <h2>Agregar Nuevo Videojuego</h2>
            <form action="#" method="post">
                <div class="form-group">
                    <label for="nombre">Nombre del juego:</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría:</label>
                    <input type="text" name="categoria" id="categoria" required>
                </div>

                <div class="form-group">
                    <label for="plataforma">Plataforma:</label>
                    <input type="text" name="plataforma" id="plataforma" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio:</label>
                    <input type="number" name="precio" id="precio" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stock">Stock:</label>
                    <input type="number" name="stock" id="stock" min="0" required>
                </div>

                <button type="submit" class="btn-primary">Agregar Juego</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Gaming Tec. Todos los derechos reservados.</p>
    </footer>
</body>
</html>