<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Juego.php';

class RepositorioJuegos
{
    private string $rutaArchivo;

    public function __construct(string $rutaArchivo)
    {
        $this->rutaArchivo = $rutaArchivo;
    }

    /** @return Juego[] */
    public function obtenerTodos(): array
    {
        return $this->convertirAJuegos($this->leerRegistros());
    }

    public function buscarPorId(int $id): Juego
    {
        foreach ($this->obtenerTodos() as $juego) {
            if ($juego->obtenerId() === $id) {
                return $juego;
            }
        }

        throw new OutOfBoundsException("No existe un juego con id $id.");
    }

    private function leerRegistros(): array
    {
        if (!is_file($this->rutaArchivo)) {
            throw new RuntimeException("No se encontró el archivo de datos: {$this->rutaArchivo}");
        }

        $contenido = file_get_contents($this->rutaArchivo);
        $registros = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($registros)) {
            throw new RuntimeException('El archivo de datos debe contener un arreglo de registros.');
        }

        return $registros;
    }

    /** @return Juego[] */
    private function convertirAJuegos(array $registros): array
    {
        return array_map(
            fn (array $registro) => Juego::desdeArreglo($registro),
            $registros
        );
    }
}