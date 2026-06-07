<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estats</title>
</head>
<body>
    <h1>Tasques per estat</h1>
    
    <?php foreach ($estats as $estat): ?>
    <h2><?= htmlspecialchars($estat['name']) ?></h2>
    <?php if (empty($tasquesPerEstat[$estat['id']])): ?>
        <p><em>No hi ha tasques</em></p>
    <?php else: ?>
        <ul>
        <?php foreach ($tasquesPerEstat[$estat['id']] as $tasca): ?>
            <li>
                <strong><?= htmlspecialchars($tasca['title']) ?></strong>
                - <?= htmlspecialchars($tasca['description']) ?>
                <form action="index.php?accio=canviar_estat" method="POST" style="display:inline;">
                    <input type="hidden" name="task_id" value="<?= $tasca['id'] ?>">
                    <select name="estat_id" onchange="this.form.submit()">
                        <?php foreach ($estats as $e): ?>
                        <option value="<?= $e['id'] ?>" <?= $e['id'] == $estat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php endforeach; ?>
    
    <p><a href="index.php">Tornar al llistat de tasques</a></p>
</body>
</html>