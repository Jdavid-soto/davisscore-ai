<?php

include("config.php");

$partido = $_POST['partido'];

$prediccion = $_POST['prediccion'];

$cuota = $_POST['cuota'];

$sql = "

INSERT INTO historial(
partido,
prediccion,
cuota
)

VALUES(
'$partido',
'$prediccion',
'$cuota'
)

";

$conexion->query($sql);

header("Location: history.php");

?>