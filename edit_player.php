<?php
session_start();

# si venimos de formulario
if (isset($_POST['edit'])){
   
    # recuperar datos del formulario
    $nom = $_POST['nom'];
    $club = $_POST['club'];
    $nacionalidad = $_POST['nacionalidad'];
    $edad = $_POST['edad'];
    $estado = $_POST['estado'];
    $posicion = $_POST['id'];

    # guardamos los datos en un array de jugador
    $jugador['nom'] = $nom;
    $jugador['club'] = $club;
    $jugador['nacionalidad'] = $nacionalidad;
    $jugador['edad'] = $edad;
    $jugador['estado'] = $estado;

    # guardar en la misma posicion del array el jugador modificado
    $_SESSION['lista_jugadores'][$posicion] = $jugador;

    #volver al inicio
    header('Location: index.php');
    exit();

} else {    
# recuperar la posicion pasada por parametro
$posicion = $_GET['id'];

# recuperar el jugador de la posicion correspondiente
$jugador = $_SESSION['lista_jugadores'][$posicion];



?>
<html>
<head>
<title>Modificar jugador</title>
</head>
<body>
<h1>Modificar jugador</h1>
<form action="edit_player.php" method="POST">
    <input type="hidden" name="posicion" value="<?= $posicion ?>" />
Nombre:<input type="text" name="nom" value="<?= $jugador['nom'] ?>" /> <br/>
Club:<input type="text" name="club" value="<?= $jugador['club'] ?>" /> <br/>
Nacionalidad:<input type="text" name="nacionalidad" value="<?= $jugador['nacionalidad'] ?>" /> <br/>
Edad:<input type="text" name="edad" value="<?= $jugador['edad'] ?>" /> <br/>
Estado:<select name="estado">
<?php
if ($jugador['estado'] == "activo") {
?>
    <option value="activo" selected>Activo</option>
    <option value="retirado">Retirado</option>
<?php } else { ?>
    <option value="activo" selected>Activo</option>
    <option value="retirado">Retirado</option>
<?php
}
?>
</select> <br/>
<input type="submit" name="edit" value="Modificar">
</form>
<br/>
<a href="index.php">Inicio</a>



</body>
</html>
<?php
}
?>
