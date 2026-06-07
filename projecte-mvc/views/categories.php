<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
</head>
<body>
    <h1>Llistat de categories</h1>
    <p><a href="index.php?accio=nova_categoria">+ Crear nova categoria</a></p>
    <ul>
        <?php foreach ($categories as $c): ?>
        <li><?= htmlspecialchars($c['name']) ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="index.php">Tornar al llistat de tasques</a></p>
</body>
</html>