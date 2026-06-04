<?php

include "conexion.php";

if(isset($_POST["usuario"])){

    $usuario = $_POST["usuario"];

    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";

    $resultado = mysqli_query($conexion,$sql);

    $usuarioBD = mysqli_fetch_assoc($resultado);

    if($usuarioBD){

        if(password_verify($password,$usuarioBD["contrassenya"])){

            $_SESSION["login"] = true;

            $_SESSION["usuario"] = $usuarioBD["usuario"];

            $_SESSION["rol"] = $usuarioBD["rol"];
            
            $_SESSION["departamento"] = $usuarioBD["departamento"];

            header("Location: index.php");

        }

    }

}

?>

<h1>Login</h1>

<form method="POST">

	Usuario:
	<input type="text" name="usuario">

<br><br>

	Contraseña:
	<input type="password" name="password">

<br><br>

	<button type="submit">
	Entrar
	</button>

</form>
