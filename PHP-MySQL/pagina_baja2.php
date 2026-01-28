<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>

<?php

require("datos_conexion2.php");

$conexion=mysqli_connect($db_host,$db_usuario,$db_contra);

$usuario = mysqli_real_escape_string($conexion, $_GET["usu"]);
$contraseña = mysqli_real_escape_string($conexion, $_GET["con"]);

if(mysqli_connect_errno()){
    echo "Fallo al conectar con la BBDD";
    exit();
}

mysqli_select_db($conexion,$db_nombrebd) or die("No se encuentra la BBDD");

mysqli_set_charset($conexion,"utf8");

//$consulta="SELECT * FROM productos WHERE NOMBREARTÍCULO LIKE '%$busqueda%'"; (INYECCIÓN SQL)

$consulta="DELETE FROM usuario WHERE Usuario = '$usuario' AND Contraseña = '$contraseña'";
echo "$consulta<br><br>";

mysqli_query($conexion,$consulta);
if(mysqli_affected_rows($conexion)>0){
    echo "Baja procesada";
} else {
    echo "No se ha encontrado el usuario o la contraseña es incorrecta.";
}

//if(mysqli_query($conexion,$consulta)){


mysqli_close($conexion);

?>

<body>
</body>
</html>