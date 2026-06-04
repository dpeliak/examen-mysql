<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "conexion.php";
?>

<?php if(isset($_SESSION["login"])) { ?>

	Usuario: <?php echo $_SESSION["usuario"]; ?><br>
	Rol: <?php echo $_SESSION["rol"]; ?><br><br>
	Departamento: <?php echo $_SESSION["departamento"]; ?><br><br>

<a href="logout.php">Logout</a>

<?php if($_SESSION["rol"] == "admin"){ ?>
	<br><a href="crearUsuario.php">Crear usuario</a>
<?php } ?>

<?php } else { ?>
	<a href="login.php">Login</a>
<?php } ?>



<h1>Productos</h1>



<a href="crear.php">Crear producto</a>
<br><br>

	<form action="filtrarCategoria.php" method="POST">
	Categoria:
	<select name="categoria">
    		<option value="Perifericos">Perifericos</option>
    		<option value="Pantallas">Pantallas</option>
    		<option value="Componentes">Componentes</option>
	</select>
	<button type="submit">Filtrar</button>
</form>
<br><br>


	
	<form action="filtrarMarca.php" method="POST">
	
	Marca: <input type="text" name="marca">
	
	<button type="submit">Filtrar Marca</button>
	
</form>
<br><br>

<a href="actualizarStock.php">Actualizar stock a 100</a>
<br><br>

<?php

$resultado = mysqli_query($conexion, "SELECT * FROM productos");


while($producto = mysqli_fetch_assoc($resultado)) {
    echo "<br><br>";
    echo "Codigo: ".$producto["codigo"]."<br>";
    echo "Nombre: ".$producto["nombre"]."<br>";
    echo "Distribuidor: ".$producto["distribuidor"]."<br>";
    echo "Precio: ".$producto["precio"]."<br>";
    echo "Stock: ".$producto["stock"]."<br>";
    echo "Categoria: ".$producto["categoria"]."<br>";
    echo "Marca: ".$producto["marca"]."<br>";
    

    echo "<a href='detalle.php?id=".$producto["id"]."'>Detalle</a> | ";
    echo "<a href='modificar.php?id=".$producto["id"]."'>Modificar</a> | ";
    echo "<a href='eliminar.php?id=".$producto["id"]."'>Eliminar</a>";
   	
}
?>
