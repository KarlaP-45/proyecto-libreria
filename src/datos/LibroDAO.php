<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/Libro.php';

class LibroDAO
{
    public function __construct(private PDO $conexion) {}

    public function obtenerTodos(): array
    {
        $consulta = $this->conexion->prepare(
            'SELECT l.id, l.titulo, g.nombre AS genero,
                    l.sinopsis, l.precio, l.ejemplares
             FROM libros l
             JOIN generos g ON l.genero_id = g.id
             ORDER BY l.id'
        );
        $consulta->execute();
        $libros = [];
        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $libros[] = Libro::desdeArreglo($fila);
        }
        return $libros;
    }

    public function buscarPorId(int $id): Libro
    {
        $consulta = $this->conexion->prepare(
            'SELECT l.id, l.titulo, g.nombre AS genero,
                    l.sinopsis, l.precio, l.ejemplares
             FROM libros l
             JOIN generos g ON l.genero_id = g.id
             WHERE l.id = :id'
        );
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        if ($fila === false) {
            throw new RuntimeException('Libro no encontrado.');
        }
        return Libro::desdeArreglo($fila);
    }
}