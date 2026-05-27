<?php

include("config.php");

$error = "";

if(isset($_POST['register'])){

$nombre = $_POST['nombre'];

$correo = $_POST['correo'];

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$verificar = "

SELECT * FROM usuarios

WHERE correo='$correo'

";

$existe = $conexion->query($verificar);

if($existe->num_rows > 0){

$error = "Ese correo ya existe";

}else{

$sql = "

INSERT INTO usuarios(
nombre,
correo,
password
)

VALUES(
'$nombre',
'$correo',
'$password'
)

";

if($conexion->query($sql)){

header("Location: login.php");

exit();

}

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Registro</title>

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
type="text"
name="nombre"
placeholder="Nombre"
required
>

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

<button name="register">

Crear Cuenta

</button>

<br><br>

<a href="login.php">

Ya tengo cuenta

</a>

</form>

</div>

</body>
</html>