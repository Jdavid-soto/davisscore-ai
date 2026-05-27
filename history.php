<?php

include("config.php");

$sql = "

SELECT * FROM historial

ORDER BY id DESC

";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Historial</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="sidebar">

<h2>⚽ DaviScore AI</h2>

<a href="home.php">🏠 Inicio</a>
<a href="history.php">📜 Historial</a>

</div>

<div class="main-content">

<h1>📜 Historial</h1>

<div class="matches-grid">

<?php

while($fila = $resultado->fetch_assoc()){

?>

<div class="match-card">

<h2>

<?php echo $fila['partido']; ?>

</h2>

<p>

<?php echo $fila['prediccion']; ?>

</p>

<p>

Cuota:
<?php echo $fila['cuota']; ?>

</p>

</div>

<?php

}

?>

</div>

</div>

</body>
</html>