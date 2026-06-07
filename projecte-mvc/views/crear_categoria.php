<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crear categoria</title>
</head>
<body>
    <h1>Crear nova categoria</h1>
    
    <form action="index.php?accio=crear_categoria" method="POST">
        <p>
            <label for="name">Nom:</label><br>
            <input type="text" id="name" name="name" required>
        </p>
        <p>
            <button type="submit">Crear categoria</button>
        </p>
    </form>
    
    <p><a href="index.php?accio=categories">Tornar al llistat de categories</a></p>
</body>
</html>