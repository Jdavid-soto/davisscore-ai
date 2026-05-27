<?php

include("config.php");

$id = $_GET['id'];

$url = "https://v3.football.api-sports.io/fixtures?id=$id";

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

$match = $data['response'][0];

?>

<!DOCTYPE html>
<html>

<head>

<title>Detalle Partido</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="main-content">

<div class="match-card">

<h1>

<?php echo $match['teams']['home']['name']; ?>

vs

<?php echo $match['teams']['away']['name']; ?>

</h1>

<h2>

<?php echo $match['goals']['home']; ?>

-

<?php echo $match['goals']['away']; ?>

</h2>

<p>

Estado:

<?php echo $match['fixture']['status']['long']; ?>

</p>

<p>

Liga:

<?php echo $match['league']['name']; ?>

</p>

</div>

</div>

</body>
</html>