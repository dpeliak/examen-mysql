<?php
include "conexion.php";

$id = $_GET["id"];
$resultado = mysqli_query($conexion,"SELECT * FROM productos WHERE id=$id");
$producto = mysqli_fetch_assoc($resultado);

if(isset($_POST["codigo"])){
    $codigo = $_POST["codigo"];
    $nombre = $_POST["nombre"];
    $distribuidor = $_POST["distribuidor"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $categoria = $_POST["categoria"];
    $marca = $_POST["marca"];

    $sql = "UPDATE productos SET
        codigo='$codigo',
        nombre='$nombre',
        distribuidor='$distribuidor',
        precio='$precio',
        stock='$stock',
        categoria='$categoria',
        marca='$marca'
        WHERE id=$id";

    mysqli_query($conexion, $sql);
    header("Location: index.php");
}
?>

<h1>Modificar producto</h1>
<form method="POST">
	Codigo: <input type="number" name="codigo" value="<?php echo $producto['codigo']; ?>"><br>
	Nombre: <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>"><br>
	Distribuidor: <input type="text" name="distribuidor" value="<?php echo $producto['distribuidor']; ?>"><br>
	Precio: <input type="number" name="precio" value="<?php echo $producto['precio']; ?>"><br>
	Stock: <input type="number" name="stock" value="<?php echo $producto['stock']; ?>"><br>
	Categoria: <input type="text" name="categoria" value="<?php echo $producto['categoria']; ?>"><br>
	Marca: <input type="text" name="marca" value="<?php echo $producto['marca']; ?>"><br>
<button type="submit">Modificar</button>
</form>
