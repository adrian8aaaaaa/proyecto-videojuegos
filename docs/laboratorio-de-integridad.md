# Laboratorio de integridad — U3S08

| # | Qué provoqué | Error (número y mensaje) | Regla de mi esquema que lo causó | Qué habría pasado con mi datos.json |
|---|---|---|---|---|
| 1 | Ítem con categoría inexistente (`categoria_id = 999`) | `ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails` | Llave foránea `fk_videojuegos_categoria` exige que `categoria_id` exista en `categorias(id)` | Se guardaría un juego con una categoría inexistente sin que nada lo frene |
| 2 | Categoría repetida (`Souls-like / RPG`) | `ERROR 1062 (23000): Duplicate entry 'Souls-like / RPG' for key 'nombre'` | Restricción `UNIQUE` en `categorias.nombre` | Quedaría la categoría repetida en el JSON sin validación automática |
| 3 | Borrar categoría con videojuegos (`id = 1`) | `ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails` | Llave foránea `fk_videojuegos_categoria` bloquea borrar una categoría en uso | El videojuego quedaría apuntando a una categoría inexistente |
| 4 | Ítem sin `descripcion` | `ERROR 1364 (HY000): Field 'descripcion' doesn't have a default value` | Columna `descripcion VARCHAR(255) NOT NULL` sin valor por defecto | Se guardaría un registro incompleto sin descripción obligatoria |
| 5 | Tabla mal escrita (`SELECT * FROM videojuego;`) | `ERROR 1146 (42S02): Table 'proyecto.videojuego' doesn't exist` | La tabla real se llama `videojuegos` (en plural) | Un error de nombre de clave o tabla fallaría sin validar esquema |
