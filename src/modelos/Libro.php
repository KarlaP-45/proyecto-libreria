<?php
declare(strict_types=1);

class Libro
{
    public function __construct(
        private int $id,
        private string $titulo,
        private string $genero,
        private string $sinopsis,
        private float $precio,
        private int $ejemplares
    ) {}

    public function obtenerId(): int { return $this->id; }
    public function obtenerTitulo(): string { return $this->titulo; }
    public function obtenerGenero(): string { return $this->genero; }
    public function obtenerSinopsis(): string { return $this->sinopsis; }
    public function obtenerPrecio(): float { return $this->precio; }
    public function obtenerEjemplares(): int { return $this->ejemplares; }
    public function estaAgotado(): bool { return $this->ejemplares <= 0; }

    public static function desdeArreglo(array $datos): self
    {
        return new self(
            (int) $datos['id'],
            (string) $datos['titulo'],
            (string) $datos['genero'],
            (string) $datos['sinopsis'],
            (float) $datos['precio'],
            (int) $datos['ejemplares']
        );
    }
}