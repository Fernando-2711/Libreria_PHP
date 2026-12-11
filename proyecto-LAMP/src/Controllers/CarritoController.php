<?php

declare(strict_types=1);

require_once __DIR__ . '/../Models/Carrito.php';

class CarritoController
{
    public function mostrar(): void
    {
        $carrito = new Carrito();

        $lineas = $carrito->obtenerLineas();

        $total = $carrito->calcularTotal();

        require __DIR__ . '/../Views/carrito.php';
    }
    public function actualizar(): void
    {
        if (
            !isset($_POST['id']) ||
            !isset($_POST['cantidad'])
        ) {
            header("Location: index.php?accion=carrito");
            exit;
        }

        $carrito = new Carrito();

        $carrito->actualizarCantidad(
            (int)$_POST['id'],
            (int)$_POST['cantidad']
        );

        header("Location: index.php?accion=carrito");
        exit;
    }
    public function eliminar(): void
    {
        if (!isset($_GET['id'])) {

            header("Location: index.php?accion=carrito");
            exit;
        }

        $carrito = new Carrito();

        $carrito->eliminarLibro(
            (int)$_GET['id']
        );

        header("Location: index.php?accion=carrito");
        exit;
    }
    public function vaciar(): void
    {
        $carrito = new Carrito();

        $carrito->vaciar();

        header("Location: index.php?accion=carrito");
        exit;
    }
}