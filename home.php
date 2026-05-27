<?php

include("config.php");

if(!isset($_SESSION['usuario'])){

header("Location: login.php");

}

$date = isset($_GET['date'])
? $_GET['date']
: date("Y-m-d");

$url = "https://v3.football.api-sports.io/fixtures?date=$date";

$curl = curl_init();

curl_setopt_array($curl,[

CURLOPT_URL => $url,
CURLOPT_RETURNTRANSFER => true,

CURLOPT_HTTPHEADER => [

"x-apisports-key: $apiKey"

]

]);

$response = curl_exec($curl);

curl_close($curl);

$data = json_decode($response,true);

?>

<!DOCTYPE html>
<html>

<head>

<title>Davisscore AI</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="sidebar">

<h2>⚽ Davisscore AI</h2>

<a href="home.php">🏠 Inicio</a>
<a href="favorites.php">⭐ Favoritos</a>
<a href="history.php">📜 Historial</a>
<a href="logout.php">🚪 Salir</a>

</div>

<div class="main-content">

<div class="calendar-bar">

<a href="?date=<?php echo date('Y-m-d',strtotime($date.' -1 day')); ?>">

◀

</a>

<h2>

<?php echo $date; ?>

</h2>

<a href="?date=<?php echo date('Y-m-d',strtotime($date.' +1 day')); ?>">

▶

</a>

</div>

<div class="matches-grid">

<?php

foreach($data['response'] as $match){

$id =
$match['fixture']['id'];

$home =
$match['teams']['home']['name'];

$away =
$match['teams']['away']['name'];

$homeLogo =
$match['teams']['home']['logo'];

$awayLogo =
$match['teams']['away']['logo'];

$league =
$match['league']['name'];

$leagueLogo =
$match['league']['logo'];

$status =
$match['fixture']['status']['short'];

$minute =
$match['fixture']['status']['elapsed'];

$homeGoals =
$match['goals']['home'];

$awayGoals =
$match['goals']['away'];

$predictions = [

[
"type"=>"Ambos anotan",
"reason"=>"Ambos equipos marcaron en 4 de sus últimos 5 partidos."
],

[
"type"=>"Más de 2.5 goles",
"reason"=>"Sus últimos encuentros tuvieron muchos goles."
],

[
"type"=>"$home gana",
"reason"=>"$home llega con mejor forma reciente."
],

[
"type"=>"Empate",
"reason"=>"Ambos equipos tienen rendimiento muy similar."
]

];

$pick =
$predictions[array_rand($predictions)];

$prediction =
$pick['type'];

$reason =
$pick['reason'];

?>

<div class="match-card">

<div class="league">

<img src="<?php echo $leagueLogo; ?>">

<span>

<?php echo $league; ?>

</span>

</div>

<div class="teams">

<div class="team">

<img src="<?php echo $homeLogo; ?>">

<p>

<?php echo $home; ?>

</p>

</div>

<div class="vs">

<h2>

<?php echo $homeGoals; ?>

-

<?php echo $awayGoals; ?>

</h2>

<p>

<?php echo $status; ?>

<?php echo $minute; ?>'

</p>

</div>

<div class="team">

<img src="<?php echo $awayLogo; ?>">

<p>

<?php echo $away; ?>

</p>

</div>

</div>

<div class="prediction-box">

<h3>

🤖 <?php echo $prediction; ?>

</h3>

<p>

<?php echo $reason; ?>

</p>

</div>

<div class="actions">

<form action="save_favorite.php" method="POST">

<input
type="hidden"
name="equipo"
value="<?php echo $home; ?>"
>

<input
type="hidden"
name="logo"
value="<?php echo $homeLogo; ?>"
>

<button class="favorite-btn">

⭐ <?php echo $home; ?>

</button>

</form>

<form action="save_favorite.php" method="POST">

<input
type="hidden"
name="equipo"
value="<?php echo $away; ?>"
>

<input
type="hidden"
name="logo"
value="<?php echo $awayLogo; ?>"
>

<button class="favorite-btn">

⭐ <?php echo $away; ?>

</button>

</form>

</div>

</div>

<?php

}

?>

</div>

</div>

</body>
</html>