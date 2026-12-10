<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Libro.php';

class RepositorioLibros
{
    private array $libros;

    public function __construct(string $rutaJson)
    {
        $arreglos = json_decode(file_get_contents($rutaJson), true);
        $this->libros = [];
        foreach ($arreglos as $arreglo) {
            $this->libros[] = Libro::desdeArreglo($arreglo);
        }
    }

    public function obtenerTodos(): array { return $this->libros; }

    public function buscarPorId(int $id): Libro
    {
        foreach ($this->libros as $libro) {
            if ($libro->obtenerId() === $id) {
                return $libro;
            }
        }
        throw new RuntimeException('Libro no encontrado.');
    }
}