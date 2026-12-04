<?php
session_start();

# recuperar el identificador
$posicion = $_GET['id'];

# borrar posicion del array en sesion
unset($_SESSION['lista_jugadores'][$posicion]);

#volver al indice

header ("Location: index.php");
exit();
?>
