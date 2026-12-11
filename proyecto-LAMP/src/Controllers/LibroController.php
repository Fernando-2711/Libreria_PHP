<?php


declare(strict_types=1);

require_once __DIR__ . '/../Models/Libro.php';

class LibroController
{
    public function catalogo(): void
    {
        if (
            isset($_GET['buscar']) &&
            trim($_GET['buscar']) !== ''
        ) {

            $libros = Libro::buscarPorTitulo(
                trim($_GET['buscar'])
            );

        } else {

            $libros = Libro::obtenerTodos();
        }

        require __DIR__ . '/../Views/catalogo.php';
    }
    public function detalle(): void
    {
        if (!isset($_GET['id'])) {

            die("Libro no encontrado");
        }

        $libro = Libro::obtenerPorId(
            (int)$_GET['id']
        );

        if (!$libro) {

            die("Libro no encontrado");
        }

        require __DIR__ . '/../Views/detalle.php';
    }
    public function agregarAlCarrito(): void
    {
        if (!isset($_GET['id'])) {
            header("Location: index.php");
            exit;
        }

        require_once __DIR__ . '/../Models/Carrito.php';

        $carrito = new Carrito();

        $carrito->agregarLibro((int)$_GET['id']);

        header("Location: index.php");
        exit;
    }
}