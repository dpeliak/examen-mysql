<?php
include "conexion.php";
if(!isset($_SESSION["login"])) header("Location: index.php");

if(isset($_POST["codigo"])){
    $codigo = $_POST["codigo"];
    $nombre = $_POST["nombre"];
    $distribuidor = $_POST["distribuidor"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $categoria = $_POST["categoria"];
    $marca = $_POST["marca"];

    $sql = "INSERT INTO productos (codigo,nombre,distribuidor,precio,stock,categoria,marca)
            VALUES ('$codigo','$nombre','$distribuidor','$precio','$stock','$categoria','$marca')";

    mysqli_query($conexion,$sql);
    header("Location: index.php");
}
?>

<h1>Crear producto</h1>
<form method="POST">
	Codigo: <input type="number" name="codigo"><br>
	Nombre: <input type="text" name="nombre"><br>
	Distribuidor: <input type="text" name="distribuidor"><br>
	Precio: <input type="number" name="precio"><br>
	Stock: <input type="number" name="stock"><br>
	Categoria:
		<select name="categoria">
		<option value="Perifericos">Perifericos</option>
		<option value="Pantallas">Pantallas</option>
		<option value="Componentes">Componentes</option>
	</select><br>
	Marca: <input type="text" name="marca">
<button type="submit">Guardar</button>
</form>
