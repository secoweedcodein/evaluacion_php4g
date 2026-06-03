<!DOCTYPE html>
<html>
<head>
    <title>Registrar Producto</title>
</head>
<body>

<h1>Registrar Producto</h1>

<form action="guardar_producto.php" method="POST">

    <label>Nombre del producto:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Precio:</label><br>
    <input type="number" name="precio"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock"><br><br>

    <label>Categoría:</label><br>
    <input type="text" name="categoria"><br><br>

    <button type="submit">Guardar Producto</button>

</form>

</body>
</html>