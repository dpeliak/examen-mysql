<?php
session_start();

	$conexion = mysqli_connect("localhost", "danylo", "1234", "recus");
	
	if(!$conexion){
	die("Error de conexión: " . mysqli_connect_error());
}
?>
