<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>

<?php
$busqueda = $_GET["buscar"];

require("datos_conexion2.php");

$conexion=mysqli_connect($db_host,$db_usuario,$db_contra);

if(mysqli_connect_errno()){
    echo "Fallo al conectar con la BBDD";
    exit();
}

mysqli_select_db($conexion,$db_nombrebd) or die("No se encuentra la BBDD");

mysqli_set_charset($conexion,"utf8");

//$consulta="SELECT * FROM productos WHERE NOMBREARTÍCULO LIKE '%$busqueda%'"; (INYECCIÓN SQL)

$consulta="SELECT * FROM productos WHERE NOMBREARTÍCULO = '$busqueda'";
echo "$consulta<br><br>";

$resultados=mysqli_query($conexion,$consulta);

while ($fila=mysqli_fetch_array($resultados, MYSQLI_ASSOC)){
echo "<table><tr><td>";
    echo $fila['CÓDIGOARTÍCULO'] . "</td><td>";
    echo $fila['NOMBREARTÍCULO'] . "</td><td>";
    echo $fila['SECCIÓN'] . "</td><td>";
    echo $fila['PRECIO'] . "</td><td>";
    echo $fila['FECHA'] . "</td><td>";
    echo $fila['PAÍSDEORIGEN'] . "</td></tr></table>"; 
    echo "<br>";
    echo "<br>";
}

mysqli_close($conexion);

?>

<body>
</body>
</html>