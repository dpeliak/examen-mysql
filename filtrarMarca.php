<?php

include "conexion.php";

$marca = $_POST["marca"];

$sql = "SELECT * FROM productos WHERE marca='$marca'";

$resultado = mysqli_query($conexion,$sql);

?>

<h1>Productos de la marca</h1>

<?php

while($producto = mysqli_fetch_assoc($resultado)){
?>

Codigo: <?php echo $producto["codigo"]; ?><br>

Nombre: <?php echo $producto["nombre"]; ?><br>

Marca: <?php echo $producto["marca"]; ?><br>

Precio: <?php echo $producto["precio"]; ?><br>

Stock: <?php echo $producto["stock"]; ?><br>

Categoria: <?php echo $producto["categoria"]; ?><br>

<br><br>

<?php } ?>

<a href="index.php">
Volver
</a>
