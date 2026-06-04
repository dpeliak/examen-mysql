<?php
include "conexion.php";

$id = $_GET["id"];
$resultado = mysqli_query($conexion,"SELECT * FROM productos WHERE id=$id");
$producto = mysqli_fetch_assoc($resultado);

	echo "Codigo: ".$producto["codigo"]."<br>";
	echo "Nombre: ".$producto["nombre"]."<br>";
	echo "Distribuidor: ".$producto["distribuidor"]."<br>";
	echo "Precio: ".$producto["precio"]."<br>";
	echo "Stock: ".$producto["stock"]."<br>";
	echo "Categoria: ".$producto["categoria"]."<br>";
	echo "Marca: ".$producto["marca"]."<br>";

echo "<a href='index.php'>Volver</a>";
?>
