<?php

include "conexion.php";

$sql = "UPDATE productos SET stock = 100";

mysqli_query($conexion,$sql);

header("Location: index.php");

?>
