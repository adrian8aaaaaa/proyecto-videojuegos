# proyecto-videojuegos

Catálogo de videojuegos **Gaming Tec** con consulta de catálogo, vista de detalle con manejo de error 404, registro de nuevos títulos y contacto. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Cómo ejecutarlo

1. Abre una terminal en la raíz del proyecto y arranca el servidor integrado de PHP apuntando a `public/`:
   ```bash
   php -d display_errors=1 -d error_reporting=E_ALL -S localhost:8000 -t public