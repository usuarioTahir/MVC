<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crear estat</title>
</head>
<body>
    <h1>Crear nou estat</h1>
    
    <form action="index.php?accio=crear_estat" method="POST">
        <p>
            <label for="name">Nom:</label><br>
            <input type="text" id="name" name="name" required>
        </p>
        <p>
            <button type="submit">Crear estat</button>
        </p>
    </form>
    
    <p><a href="index.php?accio=estats">Tornar al llistat d'estats</a></p>
</body>
</html>