<?php

declare(strict_types=1);

session_start();

require_once 'Controllers/LibroController.php';
require_once 'Controllers/CarritoController.php';

$controller = new LibroController();

if (isset($_GET['accion'])) {

    switch ($_GET['accion']) {

        case 'detalle':
            $controller->detalle();
            break;

        case 'agregar':
            $controller->agregarAlCarrito();
            break;
        case 'carrito':

            $carritoController = new CarritoController();

            $carritoController->mostrar();

            break;
        case 'actualizar':

            $carritoController = new CarritoController();

            $carritoController->actualizar();

            break;
        case 'eliminar':

            $carritoController = new CarritoController();

            $carritoController->eliminar();

            break;
        case 'vaciar':

            $carritoController = new CarritoController();

            $carritoController->vaciar();

            break;

        default:
            $controller->catalogo();
    }

} else {

    $controller->catalogo();
}