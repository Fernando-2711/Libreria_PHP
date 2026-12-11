<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del libro</title>
</head>
<body>

<h1><?= htmlspecialchars($libro['titulo']) ?></h1>

<p>

    <strong>Autor:</strong>

    <?= htmlspecialchars($libro['autor']) ?>

</p>

<p>

    <strong>Precio:</strong>

    <?= $libro['precio'] ?> €

</p>

<p>

    <strong>Descripción:</strong>

</p>

<p>

    <?= htmlspecialchars($libro['descripcion']) ?>

</p>

<p>

    <a href="index.php">
        Volver al catálogo
    </a>

</p>

</body>
</html>