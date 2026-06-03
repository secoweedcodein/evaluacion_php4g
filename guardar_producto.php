<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$stock = $_POST["stock"];
$categoria = $_POST["categoria"];

if(
    empty($nombre) ||
    empty($precio) ||
    empty($stock) ||
    empty($categoria)
){
    die("Todos los campos son obligatorios.");
}

$sql = "INSERT INTO productos
(nombre, precio, stock, categoria)
VALUES
(:nombre, :precio, :stock, :categoria)";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(":nombre", $nombre);
$stmt->bindParam(":precio", $precio);
$stmt->bindParam(":stock", $stock);
$stmt->bindParam(":categoria", $categoria);

$guardado = $stmt->execute();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Producto Guardado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="contenedor">

<?php if($guardado){ ?>

    <h1>✅ Producto Guardado</h1>

    <p class="mensaje">
        El producto fue registrado correctamente en la base de datos.
    </p>

<?php } else { ?>

    <h1>❌ Error</h1>

    <p class="mensaje-error">
        No se pudo guardar el producto.
    </p>

<?php } ?>

<br>

<a href="crear_producto.php">
    <button>Registrar otro producto</button>
</a>

<br><br>

<a href="index.php">
    <button>Volver al Inicio</button>
</a>

</div>

</body>
</html>