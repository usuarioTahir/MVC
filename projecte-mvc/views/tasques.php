<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tasques</title>
</head>
<body>
    <h1>Llistat de tasques</h1>
    <p>
        <a href="index.php?accio=nou">+ Crear nova tasca</a> | 
        <a href="index.php?accio=estats">Veure per estats</a>
    </p>
    <ul>
        <?php foreach ($tasques as $t): ?>
        <li>
            <strong><?= htmlspecialchars($t['title']) ?></strong><br>
            <?= nl2br(htmlspecialchars($t['description'])) ?><br>
            <form action="index.php?accio=canviar_estat" method="POST" style="display:inline;">
                <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
                <label>Estat:</label>
                <select name="estat_id" onchange="this.form.submit()">
                    <?php foreach ($estats as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= $e['id'] == $t['estat_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>