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

if($stmt->execute()){
    echo "✅ Producto guardado correctamente.";
}else{
    echo "❌ Error al guardar.";
}

?>