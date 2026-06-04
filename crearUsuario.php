<?php


include "conexion.php";

if($_SESSION["rol"] != "admin") header("Location: index.php");

	if(isset($_POST["usuario"])){
	
    	$usuario = $_POST["usuario"];
    	
    	$password = password_hash($_POST["password"],PASSWORD_DEFAULT);
    	$rol = $_POST["rol"];
    	
    	$departamento = $_POST["departamento"];
    	
    	mysqli_query($conexion,"INSERT INTO usuarios(usuario,contrassenya,rol,departamento) VALUES('$usuario','$password','$rol','$departamento')");
    header("Location: index.php");
}
?>

<form method="POST">

	Usuario: <input type="text" name="usuario"><br>
	
	Contraseña: <input type="password" name="password"><br>
	
	Rol: <select name="rol">
		<option value="admin">admin</option>
		<option value="user">user</option>
		<option value="contable">contable</option></select><br>
	
	Departamento: <select name="departamento">
		<option value="ventas">Ventas</option>
		<option value="comercial">Comercial</option>
		</select>
	
<button type="submit">Crear usuario</button>
</form>
