<?php

include "conexion.php";

$pass = password_hash("1234", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(usuario, contrassenya, rol) VALUES 
('admin','$pass','admin')";

mysqli_query($conexion,$sql);

echo "Usuario creado";
