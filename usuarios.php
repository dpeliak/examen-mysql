<?php
include "conexion.php";


$usuario = "admin";
$pass = password_hash("1234", PASSWORD_DEFAULT);
$rol = "admin";

$sql = "INSERT IGNORE INTO usuarios (usuario, contrassenya, rol)
        VALUES ('$usuario','$pass','$rol')";

mysqli_query($conexion, $sql);
?>
