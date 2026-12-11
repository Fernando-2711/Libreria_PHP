<?php

declare(strict_types=1);

require_once 'Db.php';

class Libro
{
    public function __construct(
        public int $id = 0,
        public string $titulo = "",
        public string $autor = "",
        public string $descripcion = "",
        public float $precio = 0
    ) {
        $this->titulo = trim($titulo);
        $this->autor = trim($autor);
        $this->descripcion = trim($descripcion);
    }

    public function validar(): bool
    {
        return $this->titulo !== ""
            && $this->autor !== ""
            && $this->descripcion !== ""
            && $this->precio >= 0;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = trim($titulo);
    }

    public function setAutor(string $autor): void
    {
        $this->autor = trim($autor);
    }

    public function setDescripcion(string $descripcion): void
    {
        $this->descripcion = trim($descripcion);
    }

    public function setPrecio(float $precio): void
    {
        $this->precio = $precio;
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTAS
    |--------------------------------------------------------------------------
    */

    public static function obtenerTodos(): array
    {
        $db = Db::getInstance();

        return $db->select(
            "SELECT * FROM Libros ORDER BY titulo"
        );
    }

    public static function obtenerPorId(int $id): array|false
    {
        $db = Db::getInstance();

        return $db->selectOne(
            "SELECT * FROM Libros WHERE id = ?",
            [$id]
        );
    }

    public static function buscarPorTitulo(string $titulo): array
    {
        $db = Db::getInstance();

        return $db->select(
            "SELECT * FROM Libros
             WHERE titulo LIKE ?
             ORDER BY titulo",
            ["%$titulo%"]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRESENTACIÓN
    |--------------------------------------------------------------------------
    */

    public function mostrar(): string
    {
        return "ID: " . $this->id . "<br>"
            . "Título: " . htmlspecialchars($this->titulo) . "<br>"
            . "Autor: " . htmlspecialchars($this->autor) . "<br>"
            . "Descripción: " . htmlspecialchars($this->descripcion) . "<br>"
            . "Precio: " . $this->precio . " €<br>";
    }

    public function aFilaTabla(): string
    {
        return "<tr>"
            . "<td><a href='detalle.php?id=" . $this->id . "'>"
            . htmlspecialchars((string)$this->id)
            . "</a></td>"
            . "<td>" . htmlspecialchars($this->titulo) . "</td>"
            . "<td>" . htmlspecialchars($this->autor) . "</td>"
            . "<td>" . htmlspecialchars((string)$this->precio) . " €</td>"
            . "</tr>";
    }
}