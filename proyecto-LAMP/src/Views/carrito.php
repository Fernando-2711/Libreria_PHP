<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carrito</title>
</head>

<body>

<h1>Carrito de la compra</h1>

<table border="1">

    <tr>
        <th>Título</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Importe</th>
        <th>Eliminar</th>
    </tr>

    <?php foreach ($lineas as $linea): ?>

        <tr>

            <td>
                <?= htmlspecialchars($linea['titulo']) ?>
            </td>

            <td>
                <?= $linea['precio'] ?> €
            </td>

            <td>
                <form method="POST" action="?accion=actualizar">
                    <input type="number" name="cantidad" min="1" value="<?= $linea['cantidad'] ?>">
                    <input type="hidden" name="id" value="<?= $linea['id'] ?>">
                    <button type="submit">Actualizar</button>
                </form>
            </td>

            <td>
                <?= $linea['importe'] ?> €
            </td>

            <td>
                <a href="?accion=eliminar&id=<?= $linea['id'] ?>">Eliminar</a>
            </td>

        </tr>

    <?php endforeach; ?>

</table>

<h2>

    Total:
    <?= $total ?> €

</h2>

<p>

    <a href="?accion=vaciar">

        Vaciar carrito

    </a>

</p>

<p>

    <a href="index.php">
        Seguir comprando
    </a>

</p>

</body>
</html>