<!DOCTYPE html>
<html>
<head>
    <title>Registrar Producto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="contenedor">

<h1 style="color:red;font-size:60px;">
    REGISTRAR PRODUCTO
</h1>

<form action="guardar_producto.php" method="POST">

    <label>Nombre del producto</label>
    <input type="text" name="nombre" required>

    <label>Precio</label>
    <input type="number" name="precio" required>

    <label>Stock</label>
    <input type="number" name="stock" required>

    <label>Categoría</label>
    <input type="text" name="categoria" required>

    <button type="submit">Guardar Producto</button>

</form>

</div>

</body>

</html>