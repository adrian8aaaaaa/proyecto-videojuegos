# Revisión de Código Limpio — U3S07

| # | Principio | Qué encontré (archivo y método) | Qué cambié | Commit |
|---|---|---|---|---|
| 1 | Nombres (cap. 2) | En `src/utilidades/vistas.php` y `RepositorioJuegos.php` se usan nombres explícitos (`mostrarTarjetaJuego`, `convertirAJuegos`, `buscarPorId`) evitando abreviaturas ambiguas | Se nombraron métodos y variables según su intención en el dominio de videojuegos | `main` |
| 2 | Funciones pequeñas (cap. 3) | `RepositorioJuegos` separó lectura (`leerRegistros`), conversión (`convertirAJuegos`) y búsqueda (`buscarPorId`) en métodos cortos de una sola responsabilidad | Cada método realiza una tarea concreta y se mantiene breve | `main` |
| 3 | Objetos (cap. 6) | Las propiedades de `Juego` y `Categoria` son privadas y las vistas consultan comportamiento (`hayDisponibilidad()`, `obtenerPrecioFormateado()`) en vez de calcular `stock > 0` | Se centralizó la disponibilidad y el formato dentro del modelo y la función `mostrarDisponibilidad()` | `main` |
