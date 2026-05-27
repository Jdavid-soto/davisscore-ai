<?php

include("config.php");

$equipo = $_POST['equipo'];

$logo = $_POST['logo'];

$sql = "

INSERT INTO favoritos(
equipo,
logo
)

VALUES(
'$equipo',
'$logo'
)

";

$conexion->query($sql);

header("Location: home.php");

?>