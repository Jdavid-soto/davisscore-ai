<?php

include("config.php");

$sql = "

SELECT * FROM favoritos

ORDER BY id DESC

";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Favoritos</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="sidebar">

<h2>⚽ DaviScore AI</h2>

<a href="home.php">🏠 Inicio</a>
<a href="favorites.php">⭐ Favoritos</a>

</div>

<div class="main-content">

<h1>⭐ Equipos Favoritos</h1>

<div class="matches-grid">

<?php

while($fila = $resultado->fetch_assoc()){

?>

<div class="match-card">

<img
src="<?php echo $fila['logo']; ?>"
width="80"
>

<h2>

<?php echo $fila['equipo']; ?>

</h2>

</div>

<?php

}

?>

</div>

</div>

</body>
</html>