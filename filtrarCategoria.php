<?php
include "conexion.php";

$categoria = $_POST["categoria"];
$resultado = mysqli_query($conexion,"SELECT * FROM productos WHERE categoria='$categoria'");

while($producto = mysqli_fetch_assoc($resultado)) {
    echo "Codigo: ".$producto["codigo"]."<br>";
    echo "Nombre: ".$producto["nombre"]."<br>";
    echo "Distribuidor: ".$producto["distribuidor"]."<br>";
    echo "Precio: ".$producto["precio"]."<br>";
    echo "Stock: ".$producto["stock"]."<br>";
    echo "Categoria: ".$producto["categoria"]."<br>";
    echo "Marca: ".$producto["marca"]."<br>";
    echo "<br><br>";
}

echo "<a href='index.php'>Volver</a>";
?>
