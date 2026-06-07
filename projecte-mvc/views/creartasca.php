<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crear tasca</title>
</head>
<body>
    <h1>Crear nova tasca</h1>
    
    <form action="index.php?accio=crear" method="POST">
        <p>
            <label for="title">Títol:</label><br>
            <input type="text" id="title" name="title" required>
        </p>
        <p>
            <label for="description">Descripció:</label><br>
            <textarea id="description" name="description" rows="4" cols="40"></textarea>
        </p>
        <p>
            <button type="submit">Crear tasca</button>
        </p>
    </form>
    
    <p><a href="index.php">Tornar al llistat</a></p>
</body>
</html>