<?php

declare(strict_types=1);

class Carrito
{
    public function __construct()
    {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    public function agregarLibro(int $idLibro): void
    {
        if (isset($_SESSION['carrito'][$idLibro])) {
            $_SESSION['carrito'][$idLibro]++;
        } else {
            $_SESSION['carrito'][$idLibro] = 1;
        }
    }

    public function actualizarCantidad(
        int $idLibro,
        int $cantidad
    ): void {

        if ($cantidad <= 0) {
            $this->eliminarLibro($idLibro);
            return;
        }

        $_SESSION['carrito'][$idLibro] = $cantidad;
    }

    public function eliminarLibro(int $idLibro): void
    {
        unset($_SESSION['carrito'][$idLibro]);
    }

    public function vaciar(): void
    {
        $_SESSION['carrito'] = [];
    }

    public function obtenerCarrito(): array
    {
        return $_SESSION['carrito'];
    }

    public function estaVacio(): bool
    {
        return empty($_SESSION['carrito']);
    }
    public function obtenerLineas(): array
    {
        $lineas = [];

        foreach ($_SESSION['carrito'] as $idLibro => $cantidad) {

            $libro = Libro::obtenerPorId($idLibro);

            if ($libro !== false) {

                $lineas[] = [
                    'id' => $libro['id'],
                    'titulo' => $libro['titulo'],
                    'precio' => $libro['precio'],
                    'cantidad' => $cantidad,
                    'importe' => $libro['precio'] * $cantidad
                ];
            }
        }

        return $lineas;
    }

    public function calcularTotal(): float
    {
        $total = 0;

        foreach ($this->obtenerLineas() as $linea) {

            $total += $linea['importe'];
        }

        return $total;
    }
}