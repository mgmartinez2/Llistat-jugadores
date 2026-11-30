<?php
session_start();
?>
<html>
<head>
	<title>Ver detalles jugadores</title>
</head>
<body>
<?php

$posicion = $_GET['id'];

$jugador = $_SESSION['lista_jugadores'][$posicion];
?>
<h1>Detalles jugador: </h1>
<ul>
	<li>Nombre: <?= $jugador['nom'] ?> </li>
	<li>Club: <?= $jugador['club'] ?> </li>
	<li>Nacionalidad: <?= $jugador['nacionalidad'] ?> </li>
	<li>Edad: <?= $jugador['edad'] ?> </li>
	<li>Estado: <?= $jugador['estado'] ?> </li>
</ul>
<br/>
<a href="index.php">Inicio</a>
</body>
</html>
