<?php
declare(strict_types=1);

class AccesoDatosException extends RuntimeException {}

function conectar(): PDO
{
    $config = require __DIR__ . '/conexion.php';
    try {
        $pdo = new PDO(
            'mysql:host=' . $config['host'] . ';port=' . $config['puerto'] . ';dbname=' . $config['base'] . ';charset=utf8mb4',
            $config['usuario'],
            $config['clave'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
        return $pdo;
    } catch (PDOException $e) {
        throw new AccesoDatosException('No se pudo conectar a la base de datos.');
    }
}