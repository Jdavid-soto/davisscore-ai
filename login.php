<?php

include("config.php");

$error = "";

if(isset($_POST['login'])){

$correo = $_POST['correo'];

$password = $_POST['password'];

$sql = "

SELECT * FROM usuarios

WHERE correo='$correo'

";

$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

$usuario = $resultado->fetch_assoc();

if(password_verify(
$password,
$usuario['password']
)){

$_SESSION['usuario'] = $usuario['id'];

$_SESSION['nombre'] = $usuario['nombre'];

header("Location: home.php");

exit();

}else{

$error = "Contraseña incorrecta";

}

}else{

$error = "Usuario no encontrado";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="auth-container">

<form method="POST" class="auth-card">

<h1>⚽ Davisscore AI</h1>

<?php

if($error != ""){

echo "

<p style='
color:red;
text-align:center;
'>

$error

</p>

";

}

?>

<input
type="email"
name="correo"
placeholder="Correo"
required
>

<input
type="password"
name="password"
placeholder="Contraseña"
required
>

<button name="login">

Ingresar

</button>

<br><br>

<a href="register.php">

Crear cuenta

</a>

</form>

</div>

</body>
</html>