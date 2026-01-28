<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
    <?php
    $conexion = new mysqli("localhost", "root", "", "usuarios");

    if ($conexion->connect_errno) {
        echo "Fallo la conexión" . $conexion->connect_errno;
    } 

    //mysqli_set_charset($conexion, "utf8"); Como se hacía anteriormente de forma procedimental

    $conexion->set_charset("utf8");

    $sql="SELECT * FROM PRODUCTOS";

    //$resultados=mysqli_query($conexion, $sql); Como se hacía anteriormente de forma procedimental

    $resultados = $conexion->query($sql);
    if ($conexion->errno) {
        die ($conexion->error);
    }

    //while ($fila=mysqli_fetch_array($resultados, MYSQLI_ASSOC)) {} Como se hacía anteriormente de forma procedimental

    while ($fila = $resultados->fetch_array(MYSQLI_ASSOC)) {
        echo "<table><tr><td>";
        echo $fila['CÓDIGOARTÍCULO'] . "</td><td>";
        echo $fila['SECCIÓN'] . "</td><td>";
        echo $fila['NOMBREARTÍCULO'] . "</td><td>";
        echo $fila['PRECIO'] . "</td><td>";
        echo $fila['FECHA'] . "</td><td>";
        echo $fila['IMPORTADO'] . "</td><td>";
        echo $fila['PAÍSDEORIGEN'] . "</td><td></tr></table><br/>";

        echo "<br>";
        echo "<br>";

    }
    $conexion->close();


    ?>
</body>
</html>