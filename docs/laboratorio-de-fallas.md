# Laboratorio de fallas — U3S07

| # | Qué rompí | Lo que predije | Excepción y mensaje real | ¿El mensaje me orienta? |
|---|---|---|---|---|
| 1 | Ruta del archivo (`datos/dato.json`) | Que lanzara una excepción indicando que no existe el archivo | `RuntimeException: No se encontró el archivo de datos: ...` | Sí, indica con claridad que falta el archivo y muestra la ruta buscada |
| 2 | Coma faltante entre registros en `datos.json` | Que `json_decode` lanzara un error de sintaxis JSON | `JsonException: Syntax error` | A medias: avisa de sintaxis JSON, pero la línea exacta la marca el editor |
| 3 | Eliminé la clave `"stock"` de un juego en `datos.json` | Que `Juego::desdeArreglo()` marcara falta de campo obligatorio | `InvalidArgumentException: Falta el campo obligatorio en Juego: stock` | Sí, señala exactamente el campo faltante y en qué clase ocurre |
| 4 | `buscarPorId(9999)` sin bloque `try / catch` | Que fallara por no encontrar el ID 9999 | `OutOfBoundsException: No existe un juego con id 9999.` | Sí, explica qué ID no existe |
| 5 | Cambié `"precio"` a `"gratis"` en `datos.json` | Que fallara por tipo de dato inválido | No lanzó excepción; `(float)` convirtió `"gratis"` a `0.0` (`$0.00 USD`) | No avisa: convierte en silencio y muestra un precio en cero sin error |
