<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Libros</title>
</head>
<body>

<h1>Catálogo de Libros</h1>

<form method="GET">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar libro"
    >

    <button type="submit">
        Buscar
    </button>

</form>

<br>
<p>
    <a href="?accion=carrito">Ver carrito</a>
</p>
<br>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Precio</th>
        <th>Carrito</th>
    </tr>

    <?php foreach ($libros as $libro): ?>

        <tr>

            <td><?= $libro['id'] ?></td>

            <td>
                <a href="?accion=detalle&id=<?= $libro['id'] ?>">
                    <?= htmlspecialchars($libro['titulo']) ?>
                </a>
            </td>

            <td>
                <?= htmlspecialchars($libro['autor']) ?>
            </td>

            <td>
                <?= $libro['precio'] ?> €
            </td>
            <td>
                <a href="?accion=agregar&id=<?= $libro['id'] ?>">Añadir</a>
            </td>
        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>

